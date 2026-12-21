<?php

namespace App\Services;

use App\Models\MetodePenarikan;
use App\Models\Nasabah;
use App\Models\PenarikanSaldo;
use App\Models\PenarikanSaldoLog;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class PenarikanSaldoService
{
    public function ajukan(Nasabah $nasabah, array $data, ?int $actorId = null): array
    {
        $metode = MetodePenarikan::findOrFail($data['metode_penarikan_id']);

        if (!$metode->status_aktif) {
            return ['error' => 'Metode penarikan yang dipilih sedang nonaktif.', 'penarikan' => null];
        }

        if ($nasabah->saldo < $data['jumlah']) {
            return [
                'error' => 'Saldo nasabah tidak mencukupi (saldo: Rp ' . number_format($nasabah->saldo, 0, ',', '.') . ').',
                'penarikan' => null,
            ];
        }

        if ($data['jumlah'] < $metode->minimal_tarik) {
            return [
                'error' => 'Jumlah penarikan kurang dari minimal Rp ' . number_format($metode->minimal_tarik, 0, ',', '.') . '.',
                'penarikan' => null,
            ];
        }

        $penarikan = DB::transaction(function () use ($nasabah, $metode, $data, $actorId) {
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

            return $item;
        });

        return ['error' => null, 'penarikan' => $penarikan];
    }

    public function ubahStatus(PenarikanSaldo $penarikanSaldo, string $newStatus, ?string $catatan, ?int $actorId = null): bool
    {
        $oldStatus = $penarikanSaldo->status;

        return DB::transaction(function () use ($penarikanSaldo, $oldStatus, $newStatus, $catatan, $actorId) {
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

        if ($editDetailRequested && !$penarikanSaldo->bisaDiedit()) {
            $incomingMetode = array_key_exists('metode_penarikan_id', $data) ? (int) $data['metode_penarikan_id'] : (int) $penarikanSaldo->metode_penarikan_id;
            $incomingJumlah = array_key_exists('jumlah', $data) ? (float) $data['jumlah'] : (float) $penarikanSaldo->jumlah;

            if ($incomingMetode !== (int) $penarikanSaldo->metode_penarikan_id || abs($incomingJumlah - (float) $penarikanSaldo->jumlah) > 0.001) {
                return [
                    'error' => 'Nominal dan metode tidak dapat diubah karena pengajuan sudah ' . strtolower($penarikanSaldo->statusLabel()) . '.',
                    'field' => 'jumlah',
                ];
            }
        }

        return DB::transaction(function () use ($penarikanSaldo, $data, $actorId, $editDetailRequested) {
            $newStatus = $data['status'];
            $catatan   = array_key_exists('catatan', $data) ? $data['catatan'] : null;

            if ($editDetailRequested && $penarikanSaldo->bisaDiedit()) {
                $metodeId = array_key_exists('metode_penarikan_id', $data)
                    ? (int) $data['metode_penarikan_id']
                    : (int) $penarikanSaldo->metode_penarikan_id;
                $jumlah = array_key_exists('jumlah', $data)
                    ? (float) $data['jumlah']
                    : (float) $penarikanSaldo->jumlah;

                $metode = MetodePenarikan::findOrFail($metodeId);

                if (!$metode->status_aktif && $metodeId !== (int) $penarikanSaldo->metode_penarikan_id) {
                    return ['error' => 'Metode penarikan yang dipilih sedang nonaktif.', 'field' => 'metode_penarikan_id'];
                }

                if ($jumlah < (float) $metode->minimal_tarik) {
                    return [
                        'error' => 'Jumlah penarikan kurang dari minimal Rp ' . number_format($metode->minimal_tarik, 0, ',', '.') . '.',
                        'field' => 'jumlah',
                    ];
                }

                $nasabah = Nasabah::where('id', $penarikanSaldo->nasabah_id)->lockForUpdate()->firstOrFail();

                if ($newStatus !== 'ditolak' && $nasabah->saldo < $jumlah) {
                    return [
                        'error' => 'Saldo nasabah tidak mencukupi (saldo: Rp ' . number_format($nasabah->saldo, 0, ',', '.') . ').',
                        'field' => 'jumlah',
                    ];
                }

                $oldMetodeId = (int) $penarikanSaldo->metode_penarikan_id;
                $oldJumlah   = (float) $penarikanSaldo->jumlah;

                $penarikanSaldo->update([
                    'metode_penarikan_id' => $metodeId,
                    'jumlah'              => $jumlah,
                ]);

                if (($oldMetodeId !== $metodeId || abs($oldJumlah - $jumlah) > 0.001) && $penarikanSaldo->status === $newStatus) {
                    $detailNote = 'Detail diubah: Rp ' . number_format($oldJumlah, 0, ',', '.') . ' -> Rp ' . number_format($jumlah, 0, ',', '.') . ' (' . $metode->nama_metode . ').';
                    PenarikanSaldoLog::create([
                        'penarikan_saldo_id' => $penarikanSaldo->id,
                        'diubah_oleh_id'     => $actorId,
                        'status_lama'        => $penarikanSaldo->status,
                        'status_baru'        => $newStatus,
                        'catatan'            => $catatan ? trim($catatan) . ' | ' . $detailNote : $detailNote,
                    ]);
                }
            }

            if (!$this->ubahStatus($penarikanSaldo, $newStatus, $catatan, $actorId)) {
                return ['error' => 'Saldo nasabah tidak mencukupi untuk menyelesaikan penarikan ini.', 'field' => 'status'];
            }

            return ['error' => null, 'field' => null];
        });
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

    public function ringkasanAnalitik(int $hari = 7): array
    {
        $hari = in_array($hari, [7, 14, 30], true) ? $hari : 7;

        $totalPengajuan = PenarikanSaldo::count();
        $totalDiajukan  = PenarikanSaldo::where('status', 'diajukan')->count();
        $totalDisetujui = PenarikanSaldo::where('status', 'disetujui')->count();
        $totalDitolak   = PenarikanSaldo::where('status', 'ditolak')->count();
        $totalSelesai   = PenarikanSaldo::where('status', 'selesai')->count();

        $totalDiproses    = $totalDisetujui + $totalSelesai + $totalDitolak;
        $rasioPersetujuan = $totalDiproses > 0
            ? round((($totalDisetujui + $totalSelesai) / $totalDiproses) * 100, 1)
            : 0.0;

        $rataRataNominal = (float) (PenarikanSaldo::where('status', 'selesai')->avg('jumlah') ?? 0);
        $totalDicairkanBulanIni = (float) PenarikanSaldo::where('status', 'selesai')
            ->whereBetween('updated_at', [now()->startOfMonth(), now()->endOfMonth()])
            ->sum('jumlah');

        [$trenLabels, $trenNominal] = $this->buildTrenHarian($hari);
        [$komposisiLabels, $komposisiNominal, $komposisiJumlah] = $this->buildKomposisiKategori();

        $topNasabah = PenarikanSaldo::selectRaw('nasabah_id, COUNT(*) as jumlah_transaksi, SUM(jumlah) as total_nominal')
            ->with('nasabah')
            ->where('status', 'selesai')
            ->groupBy('nasabah_id')
            ->orderByDesc('total_nominal')
            ->limit(5)
            ->get();

        return [
            'hari'                   => $hari,
            'totalPengajuan'         => $totalPengajuan,
            'totalDiajukan'          => $totalDiajukan,
            'totalDisetujui'         => $totalDisetujui,
            'totalDitolak'           => $totalDitolak,
            'totalSelesai'           => $totalSelesai,
            'rasioPersetujuan'       => $rasioPersetujuan,
            'rataRataNominal'        => $rataRataNominal,
            'totalDicairkanBulanIni' => $totalDicairkanBulanIni,
            'trenLabels'             => $trenLabels,
            'trenNominal'            => $trenNominal,
            'komposisiLabels'        => $komposisiLabels,
            'komposisiNominal'       => $komposisiNominal,
            'komposisiJumlah'        => $komposisiJumlah,
            'topNasabah'             => $topNasabah,
        ];
    }

    private function buildTrenHarian(int $hari): array
    {
        $start = now()->subDays($hari - 1)->startOfDay();
        $selesaiRows = PenarikanSaldo::where('status', 'selesai')
            ->where('updated_at', '>=', $start)
            ->get(['jumlah', 'updated_at']);

        $byDate = [];
        foreach ($selesaiRows as $row) {
            $key = Carbon::parse($row->updated_at)->format('Y-m-d');
            $byDate[$key] = ($byDate[$key] ?? 0) + (float) $row->jumlah;
        }

        $labels = [];
        $nominal = [];
        for ($i = $hari - 1; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $labels[] = $date->format('d M');
            $nominal[] = (float) ($byDate[$date->format('Y-m-d')] ?? 0);
        }

        return [$labels, $nominal];
    }

    private function buildKomposisiKategori(): array
    {
        $labels = [
            'tunai'    => 'Kasir Tunai',
            'transfer' => 'Transfer Bank',
            'ewallet'  => 'E-Wallet',
        ];
        $totals = ['tunai' => 0.0, 'transfer' => 0.0, 'ewallet' => 0.0];
        $counts = ['tunai' => 0, 'transfer' => 0, 'ewallet' => 0];

        $metodeRows = PenarikanSaldo::with('metodePenarikan')
            ->where('status', 'selesai')
            ->get();

        foreach ($metodeRows as $row) {
            $kat = $row->metodePenarikan?->kategori ?? 'tunai';
            if (!isset($totals[$kat])) {
                $kat = 'tunai';
            }
            $totals[$kat] += (float) $row->jumlah;
            $counts[$kat]++;
        }

        return [array_values($labels), array_values($totals), array_values($counts)];
    }
}