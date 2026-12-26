<?php

namespace App\Services;

use App\Models\MetodePenarikan;
use App\Models\Nasabah;
use App\Models\PenarikanSaldo;
use App\Models\PenarikanSaldoLog;
use Illuminate\Support\Facades\DB;

class PenarikanSaldoService
{
    /**
     * Saldo yang masih bisa diajukan: saldo dikurangi pengajuan lain yang
     * belum selesai (diajukan atau disetujui).
     */
    public function saldoTersedia(Nasabah $nasabah, ?int $kecualiId = null): float
    {
        $tertunda = (float) PenarikanSaldo::where('nasabah_id', $nasabah->id)
            ->whereIn('status', ['diajukan', 'disetujui'])
            ->when($kecualiId, fn ($q) => $q->where('id', '!=', $kecualiId))
            ->sum('jumlah');

        return max(0, round((float) $nasabah->saldo - $tertunda, 2));
    }

    private function pesanSaldoKurang(Nasabah $nasabah, float $tersedia): string
    {
        return 'Saldo nasabah tidak mencukupi (saldo: ' . $this->rupiah($nasabah->saldo)
            . ', bisa ditarik: ' . $this->rupiah($tersedia) . ' setelah dikurangi pengajuan yang masih diproses).';
    }

    /** Kunci baris lalu samakan model dengan isi database, supaya status yang dicek selalu terbaru. */
    private function kunci(PenarikanSaldo $penarikanSaldo): void
    {
        $terbaru = PenarikanSaldo::lockForUpdate()->findOrFail($penarikanSaldo->id);
        $penarikanSaldo->setRawAttributes($terbaru->getAttributes(), true);
    }

    public function ajukan(Nasabah $nasabah, array $data, ?int $actorId = null): array
    {
        $metode = MetodePenarikan::findOrFail($data['metode_penarikan_id']);

        if (!$metode->status_aktif) {
            return ['error' => 'Metode penarikan yang dipilih sedang nonaktif.', 'penarikan' => null];
        }

        if ($data['jumlah'] < $metode->minimal_tarik) {
            return [
                'error' => 'Jumlah penarikan kurang dari minimal Rp ' . number_format($metode->minimal_tarik, 0, ',', '.') . '.',
                'penarikan' => null,
            ];
        }

        return DB::transaction(function () use ($nasabah, $metode, $data, $actorId) {
            $nasabah = Nasabah::lockForUpdate()->findOrFail($nasabah->id);
            $tersedia = $this->saldoTersedia($nasabah);

            if ($tersedia < $data['jumlah']) {
                return ['error' => $this->pesanSaldoKurang($nasabah, $tersedia), 'penarikan' => null];
            }

            $catatan = isset($data['catatan']) ? trim($data['catatan']) : null;

            $item = PenarikanSaldo::create([
                'nasabah_id'          => $nasabah->id,
                'metode_penarikan_id' => $metode->id,
                'jumlah'              => $data['jumlah'],
                'catatan'             => $catatan,
                'status'              => 'diajukan',
            ]);

            PenarikanSaldoLog::create([
                'penarikan_saldo_id' => $item->id,
                'diubah_oleh_id'     => $actorId,
                'status_lama'        => null,
                'status_baru'        => 'diajukan',
                'catatan'            => $catatan ?: 'Pengajuan penarikan saldo dibuat.',
            ]);

            return ['error' => null, 'penarikan' => $item];
        });
    }

    public function ubahStatus(PenarikanSaldo $penarikanSaldo, string $newStatus, ?string $catatan, ?int $actorId = null): bool
    {
        return DB::transaction(function () use ($penarikanSaldo, $newStatus, $catatan, $actorId) {
            $this->kunci($penarikanSaldo);
            $oldStatus = $penarikanSaldo->status;

            // Selesai dan Ditolak adalah status akhir.
            if ($oldStatus !== $newStatus && !$penarikanSaldo->bisaDiedit()) {
                return false;
            }

            if ($newStatus === 'selesai' && $oldStatus !== 'selesai') {
                $nasabah = Nasabah::where('id', $penarikanSaldo->nasabah_id)->lockForUpdate()->firstOrFail();
                if ($nasabah->saldo < $penarikanSaldo->jumlah) {
                    return false;
                }
                $nasabah->decrement('saldo', $penarikanSaldo->jumlah);
            }

            $cleanCatatan = $catatan !== null ? trim($catatan) : $penarikanSaldo->catatan;

            $penarikanSaldo->update([
                'status'  => $newStatus,
                'catatan' => $cleanCatatan,
            ]);

            if ($oldStatus !== $newStatus || $cleanCatatan !== $penarikanSaldo->getOriginal('catatan')) {
                PenarikanSaldoLog::create([
                    'penarikan_saldo_id' => $penarikanSaldo->id,
                    'diubah_oleh_id'     => $actorId,
                    'status_lama'        => $oldStatus,
                    'status_baru'        => $newStatus,
                    'catatan'            => $cleanCatatan,
                ]);
            }

            return true;
        });
    }

    public function perbaruiPengajuan(PenarikanSaldo $penarikanSaldo, array $data, ?int $actorId = null): array
    {
        $editDetailRequested = array_key_exists('metode_penarikan_id', $data) || array_key_exists('jumlah', $data);

        return DB::transaction(function () use ($penarikanSaldo, $data, $actorId, $editDetailRequested) {
            $this->kunci($penarikanSaldo);
            $newStatus = $data['status'];

            if (!$penarikanSaldo->bisaDiedit()) {
                $galat = $editDetailRequested ? $this->cekDetailTerkunci($penarikanSaldo, $data) : null;
                if ($galat) {
                    return $galat;
                }

                if ($newStatus !== $penarikanSaldo->status) {
                    return [
                        'error' => 'Status tidak dapat diubah karena pengajuan sudah ' . strtolower($penarikanSaldo->statusLabel()) . '.',
                        'field' => 'status',
                    ];
                }
            }

            $catatan   = array_key_exists('catatan', $data) ? $data['catatan'] : null;

            if ($editDetailRequested && $penarikanSaldo->bisaDiedit()) {
                $galat = $this->terapkanDetail($penarikanSaldo, $data, $catatan, $actorId);
                if ($galat) {
                    return $galat;
                }
            }

            if (!$this->ubahStatus($penarikanSaldo, $newStatus, $catatan, $actorId)) {
                return ['error' => 'Saldo nasabah tidak mencukupi untuk menyelesaikan penarikan ini.', 'field' => 'status'];
            }

            return ['error' => null, 'field' => null];
        });
    }

    /** Metode & nominal yang diminta; field yang tidak dikirim memakai nilai saat ini. */
    private function detailDiminta(PenarikanSaldo $penarikanSaldo, array $data): array
    {
        $metodeId = array_key_exists('metode_penarikan_id', $data)
            ? (int) $data['metode_penarikan_id']
            : (int) $penarikanSaldo->metode_penarikan_id;
        $jumlah = array_key_exists('jumlah', $data)
            ? (float) $data['jumlah']
            : (float) $penarikanSaldo->jumlah;

        return [$metodeId, $jumlah];
    }

    private function detailBerubah(PenarikanSaldo $penarikanSaldo, int $metodeId, float $jumlah): bool
    {
        return $metodeId !== (int) $penarikanSaldo->metode_penarikan_id
            || abs($jumlah - (float) $penarikanSaldo->jumlah) > 0.001;
    }

    /** Pengajuan yang sudah tidak bisa diedit hanya boleh dikirim ulang tanpa perubahan detail. */
    private function cekDetailTerkunci(PenarikanSaldo $penarikanSaldo, array $data): ?array
    {
        [$metodeId, $jumlah] = $this->detailDiminta($penarikanSaldo, $data);

        if (!$this->detailBerubah($penarikanSaldo, $metodeId, $jumlah)) {
            return null;
        }

        return [
            'error' => 'Nominal dan metode tidak dapat diubah karena pengajuan sudah ' . strtolower($penarikanSaldo->statusLabel()) . '.',
            'field' => 'jumlah',
        ];
    }

    /** Validasi lalu simpan perubahan metode/nominal. Mengembalikan galat atau null bila berhasil. */
    private function terapkanDetail(PenarikanSaldo $penarikanSaldo, array $data, ?string $catatan, ?int $actorId): ?array
    {
        $newStatus = $data['status'];
        [$metodeId, $jumlah] = $this->detailDiminta($penarikanSaldo, $data);
        $metode = MetodePenarikan::findOrFail($metodeId);

        $galat = $this->validasiDetail($penarikanSaldo, $metode, $jumlah, $newStatus);
        if ($galat) {
            return $galat;
        }

        $oldJumlah = (float) $penarikanSaldo->jumlah;
        $berubah   = $this->detailBerubah($penarikanSaldo, $metodeId, $jumlah);

        $penarikanSaldo->update([
            'metode_penarikan_id' => $metodeId,
            'jumlah'              => $jumlah,
        ]);

        if ($berubah && $penarikanSaldo->status === $newStatus) {
            $detailNote = 'Detail diubah: ' . $this->rupiah($oldJumlah) . ' -> ' . $this->rupiah($jumlah) . ' (' . $metode->nama_metode . ').';
            PenarikanSaldoLog::create([
                'penarikan_saldo_id' => $penarikanSaldo->id,
                'diubah_oleh_id'     => $actorId,
                'status_lama'        => $penarikanSaldo->status,
                'status_baru'        => $newStatus,
                'catatan'            => $catatan ? trim($catatan) . ' | ' . $detailNote : $detailNote,
            ]);
        }

        return null;
    }

    private function validasiDetail(PenarikanSaldo $penarikanSaldo, MetodePenarikan $metode, float $jumlah, string $newStatus): ?array
    {
        if (!$metode->status_aktif && (int) $metode->id !== (int) $penarikanSaldo->metode_penarikan_id) {
            return ['error' => 'Metode penarikan yang dipilih sedang nonaktif.', 'field' => 'metode_penarikan_id'];
        }

        if ($jumlah < (float) $metode->minimal_tarik) {
            return ['error' => 'Jumlah penarikan kurang dari minimal ' . $this->rupiah($metode->minimal_tarik) . '.', 'field' => 'jumlah'];
        }

        $nasabah = Nasabah::where('id', $penarikanSaldo->nasabah_id)->lockForUpdate()->firstOrFail();

        // Menaikkan nominal dihitung bersama pengajuan lain yang masih diproses.
        $batas = $jumlah > (float) $penarikanSaldo->jumlah
            ? $this->saldoTersedia($nasabah, $penarikanSaldo->id)
            : (float) $nasabah->saldo;

        if ($newStatus !== 'ditolak' && $batas < $jumlah) {
            return ['error' => $this->pesanSaldoKurang($nasabah, $batas), 'field' => 'jumlah'];
        }

        return null;
    }

    private function rupiah($nilai): string
    {
        return 'Rp ' . number_format($nilai, 0, ',', '.');
    }

    public function prosesBulk(array $ids, string $targetStatus, ?string $catatan, ?int $actorId = null): int
    {
        $items = PenarikanSaldo::whereIn('id', $ids)
            ->where('status', 'diajukan')
            ->get();

        $updated = 0;
        foreach ($items as $item) {
            $ok = $this->ubahStatus($item, $targetStatus, $catatan ?: $item->catatan, $actorId);
            if ($ok) {
                $updated++;
            }
        }

        return $updated;
    }

    public function batalkan(PenarikanSaldo $penarikanSaldo): bool
    {
        if (!$penarikanSaldo->bisaDibatalkan()) {
            return false;
        }

        $penarikanSaldo->delete();

        return true;
    }

    /** Dipertahankan untuk kompatibilitas; logika ada di PenarikanSaldoAnalitik. */
    public function ringkasanAnalitik(int $hari = 7): array
    {
        return app(PenarikanSaldoAnalitik::class)->ringkasan($hari);
    }
}
