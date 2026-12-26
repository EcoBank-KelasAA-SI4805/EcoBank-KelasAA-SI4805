<?php

namespace App\Http\Controllers;

use App\Models\JenisSampah;
use App\Models\MutasiStok;
use App\Models\Nasabah;
use App\Models\Promo;
use App\Models\Setoran;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * P-15: CRUD Setoran Sampah
 * Muhamad Malik Zhafran Badarudin – 102022400354
 *
 * C: catat setoran (nasabah, jenis, berat) -> total rupiah dihitung (termasuk bonus promo)
 *    -> saldo dan poin nasabah bertambah
 * R: daftar + detail setoran, filter tanggal/nasabah
 * U: koreksi berat/jenis -> total dan saldo dihitung ulang
 * D: hapus setoran -> saldo nasabah dikurangi balik
 */
class SetoranController extends Controller
{
    public function index(Request $request)
    {
        $dari = $request->input('dari');
        $sampai = $request->input('sampai');
        $nasabahId = $request->input('nasabah_id');

        $query = Setoran::query()
            ->when($dari, fn ($q) => $q->whereDate('tanggal', '>=', $dari))
            ->when($sampai, fn ($q) => $q->whereDate('tanggal', '<=', $sampai))
            ->when($nasabahId, fn ($q) => $q->where('nasabah_id', $nasabahId));

        $totalTransaksi = (clone $query)->count();
        $totalBerat = (float) (clone $query)->sum('total_berat');
        $totalRupiah = (float) (clone $query)->sum('total_rupiah');

        $setoran = $query->with(['nasabah', 'petugas'])->withCount('detail')
            ->orderByDesc('tanggal')->orderByDesc('id')
            ->paginate(10)->withQueryString();

        $nasabahList = $this->nasabahList();

        return view('admin.setoran.index', compact(
            'setoran', 'dari', 'sampai', 'nasabahId', 'nasabahList',
            'totalTransaksi', 'totalBerat', 'totalRupiah'
        ));
    }

    public function create()
    {
        return view('admin.setoran.form', [
            'setoran' => new Setoran(['tanggal' => now()]),
            'isEdit' => false,
            'items' => [],
            'nasabahList' => $this->nasabahList(),
            'jenisList' => JenisSampah::aktif()->orderBy('nama_jenis')->get(),
            'promoList' => $this->promoList(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request, true);
        $items = $this->hitungItems($data['items'], $data['tanggal']);
        $poin = Setoran::hitungPoin($items['total_rupiah']);

        $setoran = DB::transaction(function () use ($data, $items, $poin) {
            $nasabah = Nasabah::lockForUpdate()->findOrFail($data['nasabah_id']);

            $setoran = Setoran::create([
                'nasabah_id' => $nasabah->id,
                'petugas_id' => Auth::id(),
                'tanggal' => $data['tanggal'],
                'total_berat' => $items['total_berat'],
                'total_rupiah' => $items['total_rupiah'],
                'poin' => $poin,
                'catatan' => $data['catatan'] ?? null,
            ]);
            $setoran->detail()->createMany($items['rows']);

            $nasabah->increment('saldo', $items['total_rupiah']);
            $nasabah->increment('poin', $poin);

            return $setoran;
        });

        return redirect()->route('admin.setoran.show', $setoran)
            ->with('success', 'Setoran berhasil dicatat. Saldo nasabah bertambah Rp ' . $this->rupiah($items['total_rupiah']) . ' dan poin bertambah ' . $this->rupiah($poin) . '.');
    }

    public function show(Setoran $setoran)
    {
        $setoran->load(['nasabah', 'petugas', 'detail.jenisSampah']);

        return view('admin.setoran.show', compact('setoran'));
    }

    public function edit(Setoran $setoran)
    {
        $setoran->load(['nasabah', 'detail']);
        $dipakai = $setoran->detail->pluck('jenis_sampah_id')->all();

        return view('admin.setoran.form', [
            'setoran' => $setoran,
            'isEdit' => true,
            'items' => $setoran->detail->map(fn ($d) => [
                'jenis_sampah_id' => $d->jenis_sampah_id,
                'berat' => (float) $d->berat,
            ])->all(),
            'nasabahList' => $this->nasabahList(),
            // Jenis yang sudah nonaktif tetap tampil jika sudah dipakai di setoran ini.
            'jenisList' => JenisSampah::where(fn ($q) => $q->where('status_aktif', true)->orWhereIn('id', $dipakai))
                ->orderBy('nama_jenis')->get(),
            'promoList' => $this->promoList(),
        ]);
    }

    public function update(Request $request, Setoran $setoran)
    {
        $setoran->load('detail');
        $data = $this->validated($request, false);

        // Jenis yang sudah ada di setoran ini memakai harga dan bonus saat transaksi awal,
        // jenis baru memakai harga terbaru dan promo yang berlaku.
        $detailLama = $setoran->detail->keyBy('jenis_sampah_id');
        $items = $this->hitungItems($data['items'], $data['tanggal'], $detailLama);
        $poin = Setoran::hitungPoin($items['total_rupiah']);
        $selisihPoin = $poin - (int) $setoran->poin;

        $totalLama = (float) $setoran->total_rupiah;
        $selisih = round($items['total_rupiah'] - $totalLama, 2);

        DB::transaction(function () use ($setoran, $data, $items, $selisih, $poin, $selisihPoin, $detailLama) {
            $nasabah = Nasabah::lockForUpdate()->findOrFail($setoran->nasabah_id);

            if ($selisih < 0 && (float) $nasabah->saldo < abs($selisih)) {
                throw ValidationException::withMessages([
                    'items' => 'Koreksi ditolak: saldo nasabah (Rp ' . $this->rupiah((float) $nasabah->saldo)
                        . ') tidak cukup untuk dikurangi Rp ' . $this->rupiah(abs($selisih)) . '.',
                ]);
            }

            if ($nasabah->poin + $selisihPoin < 0) {
                throw ValidationException::withMessages([
                    'items' => 'Koreksi ditolak: poin dari setoran ini sudah ditukar dengan reward.',
                ]);
            }

            $setoran->detail()->delete();
            $setoran->detail()->createMany($items['rows']);

            if ($kurang = $this->jenisStokMinus($detailLama->keys()->all())) {
                throw ValidationException::withMessages([
                    'items' => "Koreksi ditolak: stok {$kurang} akan menjadi negatif karena sebagian sudah keluar dari gudang.",
                ]);
            }

            $setoran->update([
                'tanggal' => $data['tanggal'],
                'total_berat' => $items['total_berat'],
                'total_rupiah' => $items['total_rupiah'],
                'poin' => $poin,
                'catatan' => $data['catatan'] ?? null,
            ]);
            $nasabah->increment('poin', $selisihPoin);

            if ($selisih > 0) {
                $nasabah->increment('saldo', $selisih);
            } elseif ($selisih < 0) {
                $nasabah->decrement('saldo', abs($selisih));
            }
        });

        return redirect()->route('admin.setoran.show', $setoran)
            ->with('success', 'Setoran berhasil dikoreksi. Total, saldo, dan poin nasabah sudah dihitung ulang.');
    }

    public function destroy(Setoran $setoran)
    {
        try {
            DB::transaction(function () use ($setoran) {
                $nasabah = Nasabah::lockForUpdate()->findOrFail($setoran->nasabah_id);
                $total = (float) $setoran->total_rupiah;
                $jenisIds = $setoran->detail()->pluck('jenis_sampah_id')->all();

                if ((float) $nasabah->saldo < $total) {
                    throw new \DomainException('saldo nasabah sudah tidak cukup untuk dikurangi kembali (sebagian sudah ditarik).');
                }

                if ($nasabah->poin < (int) $setoran->poin) {
                    throw new \DomainException('poin dari setoran ini sudah ditukar dengan reward.');
                }

                $nasabah->decrement('saldo', $total);
                $nasabah->decrement('poin', (int) $setoran->poin);
                $setoran->detail()->delete();
                $setoran->delete();

                if ($kurang = $this->jenisStokMinus($jenisIds)) {
                    throw new \DomainException("stok {$kurang} akan menjadi negatif (sebagian sudah keluar dari gudang).");
                }
            });
        } catch (\DomainException $e) {
            return back()->with('error', 'Setoran tidak dapat dihapus karena ' . $e->getMessage());
        }

        return redirect()->route('admin.setoran.index')
            ->with('success', 'Setoran berhasil dihapus. Saldo dan poin nasabah sudah dikurangi kembali.');
    }

    /** Nama jenis pertama yang stok gudangnya menjadi negatif, atau null bila aman. */
    private function jenisStokMinus(array $jenisIds): ?string
    {
        foreach ($jenisIds as $id) {
            if (MutasiStok::stokSaatIni((int) $id) < 0) {
                return JenisSampah::whereKey($id)->value('nama_jenis');
            }
        }

        return null;
    }

    /** Data promo untuk estimasi subtotal di form. */
    private function promoList()
    {
        return Promo::get()->map(fn (Promo $p) => [
            'jenis' => $p->id_jenis,
            'tipe' => $p->tipe_bonus,
            'nilai' => (float) $p->nilai_bonus,
            'mulai' => $p->tgl_mulai->format('Y-m-d'),
            'selesai' => $p->tgl_selesai->format('Y-m-d'),
        ])->values();
    }

    private function nasabahList()
    {
        return Nasabah::whereRaw('LOWER(role) = ?', ['nasabah'])->orderBy('nama')->get();
    }

    private function validated(Request $request, bool $isCreate): array
    {
        $rules = [
            'tanggal' => ['required', 'date', 'before_or_equal:today'],
            'catatan' => ['nullable', 'string', 'max:500'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.jenis_sampah_id' => ['required', 'distinct', 'exists:jenis_sampah,id'],
            'items.*.berat' => ['required', 'numeric', 'min:0.01', 'max:99999'],
        ];

        if ($isCreate) {
            $rules['nasabah_id'] = ['required', 'exists:nasabah,id'];
        }

        return $request->validate($rules, [
            'nasabah_id.required' => 'Nasabah wajib dipilih.',
            'tanggal.before_or_equal' => 'Tanggal setoran tidak boleh melebihi hari ini.',
            'items.required' => 'Minimal satu jenis sampah harus diisi.',
            'items.*.jenis_sampah_id.required' => 'Jenis sampah wajib dipilih.',
            'items.*.jenis_sampah_id.distinct' => 'Jenis sampah yang sama tidak boleh diisi dua kali.',
            'items.*.berat.required' => 'Berat wajib diisi.',
            'items.*.berat.min' => 'Berat minimal 0,01 kg.',
        ]);
    }

    /**
     * Hitung subtotal tiap baris (harga + bonus promo) dan total setoran.
     * Bila ada beberapa promo untuk jenis yang sama, dipakai bonus terbesar.
     *
     * @param  Collection|null  $detailLama  detail yang sudah tercatat, dikunci per jenis_sampah_id
     */
    private function hitungItems(array $items, string $tanggal, ?Collection $detailLama = null): array
    {
        $detailLama ??= collect();
        $jenisIds = collect($items)->pluck('jenis_sampah_id');
        $jenis = JenisSampah::whereIn('id', $jenisIds)->get()->keyBy('id');
        $promo = Promo::whereIn('id_jenis', $jenisIds)->berlakuPada($tanggal)->get()->groupBy('id_jenis');
        $rows = [];
        $totalBerat = 0;
        $totalRupiah = 0;

        foreach (array_values($items) as $i => $item) {
            $jenisId = (int) $item['jenis_sampah_id'];
            $j = $jenis[$jenisId];

            $lama = $detailLama->get($jenisId);

            if (! $lama && ! $j->status_aktif) {
                throw ValidationException::withMessages([
                    "items.$i.jenis_sampah_id" => "Jenis \"{$j->nama_jenis}\" sedang nonaktif dan tidak bisa dipakai untuk setoran.",
                ]);
            }

            $berat = round((float) $item['berat'], 2);
            $harga = (float) ($lama ? $lama->harga_per_kg : $j->harga_per_kg);
            $bonus = $lama
                ? (float) $lama->bonus_per_kg
                : (float) $promo->get($jenisId, collect())->max(fn (Promo $p) => $p->bonusPerKg($harga));
            $subtotal = round($berat * ($harga + $bonus), 2);

            $rows[] = [
                'jenis_sampah_id' => $jenisId,
                'berat' => $berat,
                'harga_per_kg' => $harga,
                'bonus_per_kg' => $bonus,
                'subtotal' => $subtotal,
            ];
            $totalBerat += $berat;
            $totalRupiah += $subtotal;
        }

        return [
            'rows' => $rows,
            'total_berat' => round($totalBerat, 2),
            'total_rupiah' => round($totalRupiah, 2),
        ];
    }

    private function rupiah(float $nilai): string
    {
        return number_format($nilai, 0, ',', '.');
    }
}
