<?php

namespace App\Http\Controllers;

use App\Models\JenisSampah;
use App\Models\MutasiStok;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

/**
 * P-19 CRUD Inventaris Stok Gudang (Dhafin)
 *
 * C : catat stok masuk/keluar manual (jenis, berat, alasan)
 * R : daftar stok per jenis + riwayat mutasi
 * U : penyesuaian stok (stok opname)
 * D : hapus catatan stok
 */
class StokGudangController extends Controller
{
    // R — daftar stok per jenis sampah
    public function index(Request $request)
    {
        $q = $request->string('q')->trim()->toString();
        $kategori = $request->string('kategori')->toString();

        $ringkasan = MutasiStok::ringkasanPerJenis();

        $jenisList = JenisSampah::query()
            ->when($q, fn ($query) => $query->where('nama_jenis', 'like', "%{$q}%"))
            ->when($kategori, fn ($query) => $query->where('kategori', $kategori))
            ->orderBy('kategori')->orderBy('nama_jenis')
            ->get()
            ->map(function (JenisSampah $jenis) use ($ringkasan) {
                $jenis->stok = $ringkasan->get($jenis->id, [
                    'setoran' => 0, 'masuk' => 0, 'keluar' => 0,
                    'penyesuaian' => 0, 'stok' => 0, 'terakhir' => null,
                ]);
                return $jenis;
            })
            ->filter(fn ($jenis) => $jenis->status_aktif || $jenis->stok['stok'] != 0)
            ->values();

        $statistik = [
            'total_stok' => round($ringkasan->sum('stok'), 2),
            'jenis_tersedia' => $ringkasan->filter(fn ($r) => $r['stok'] > 0)->count(),
            'mutasi_bulan_ini' => MutasiStok::whereYear('tanggal', now()->year)
                ->whereMonth('tanggal', now()->month)->count(),
        ];

        return view('admin.stok.index', [
            'jenisList' => $jenisList,
            'statistik' => $statistik,
            'q' => $q,
            'kategori' => $kategori,
            'kategoriList' => JenisSampah::KATEGORI,
        ]);
    }

    // R — riwayat seluruh mutasi stok (dengan filter)
    public function riwayat(Request $request)
    {
        $filter = $request->validate([
            'jenis_sampah_id' => ['nullable', 'integer'],
            'tipe' => ['nullable', Rule::in(array_keys(MutasiStok::TIPE))],
            'dari' => ['nullable', 'date'],
            'sampai' => ['nullable', 'date', 'after_or_equal:dari'],
        ]);

        $mutasi = MutasiStok::with(['jenisSampah', 'pencatat'])
            ->when($filter['jenis_sampah_id'] ?? null, fn ($q, $v) => $q->where('jenis_sampah_id', $v))
            ->when($filter['tipe'] ?? null, fn ($q, $v) => $q->where('tipe', $v))
            ->when($filter['dari'] ?? null, fn ($q, $v) => $q->whereDate('tanggal', '>=', $v))
            ->when($filter['sampai'] ?? null, fn ($q, $v) => $q->whereDate('tanggal', '<=', $v))
            ->orderByDesc('tanggal')->orderByDesc('id')
            ->paginate(15)->withQueryString();

        return view('admin.stok.riwayat', [
            'mutasi' => $mutasi,
            'filter' => $filter,
            'jenisOptions' => JenisSampah::orderBy('nama_jenis')->get(['id', 'nama_jenis']),
        ]);
    }

    // R — detail stok satu jenis + riwayat mutasinya
    public function show(JenisSampah $jenisSampah)
    {
        $ringkasan = MutasiStok::ringkasanPerJenis()->get($jenisSampah->id, [
            'setoran' => 0, 'masuk' => 0, 'keluar' => 0,
            'penyesuaian' => 0, 'stok' => 0, 'terakhir' => null,
        ]);

        $mutasi = $jenisSampah->mutasiStok()->with('pencatat')
            ->orderByDesc('tanggal')->orderByDesc('id')
            ->paginate(10);

        return view('admin.stok.show', compact('jenisSampah', 'ringkasan', 'mutasi'));
    }

    // C — form catat stok masuk/keluar
    public function create(Request $request)
    {
        return view('admin.stok.form', [
            'jenisOptions' => JenisSampah::orderBy('nama_jenis')->get(),
            'stokMap' => MutasiStok::ringkasanPerJenis()->map(fn ($r) => $r['stok']),
            'pilihJenis' => $request->integer('jenis') ?: null,
            'pilihTipe' => in_array($request->query('tipe'), ['masuk', 'keluar'], true) ? $request->query('tipe') : 'masuk',
        ]);
    }

    // C — simpan mutasi masuk/keluar manual
    public function store(Request $request)
    {
        $data = $request->validate([
            'jenis_sampah_id' => ['required', 'integer', 'exists:jenis_sampah,id'],
            'tipe' => ['required', Rule::in([MutasiStok::TIPE_MASUK, MutasiStok::TIPE_KELUAR])],
            'berat' => ['required', 'numeric', 'min:0.01', 'max:99999.99'],
            'alasan' => ['required', 'string', 'min:3', 'max:255'],
            'tanggal' => ['required', 'date', 'before_or_equal:today'],
        ], [
            'jenis_sampah_id.required' => 'Jenis sampah wajib dipilih.',
            'tipe.required' => 'Tipe mutasi wajib dipilih.',
            'tipe.in' => 'Tipe mutasi hanya boleh stok masuk atau stok keluar.',
            'berat.required' => 'Berat wajib diisi.',
            'berat.min' => 'Berat minimal 0,01 kg.',
            'alasan.required' => 'Alasan mutasi wajib diisi.',
            'tanggal.before_or_equal' => 'Tanggal tidak boleh melebihi hari ini.',
        ]);

        $jenis = JenisSampah::findOrFail($data['jenis_sampah_id']);

        if ($data['tipe'] === MutasiStok::TIPE_MASUK && ! $jenis->status_aktif) {
            throw ValidationException::withMessages([
                'jenis_sampah_id' => 'Jenis sampah nonaktif tidak bisa menerima stok masuk.',
            ]);
        }

        $mutasi = DB::transaction(function () use ($data) {
            $stok = MutasiStok::stokSaatIni((int) $data['jenis_sampah_id']);
            $berat = round((float) $data['berat'], 2);

            if ($data['tipe'] === MutasiStok::TIPE_KELUAR && $berat > $stok) {
                throw ValidationException::withMessages([
                    'berat' => 'Berat keluar (' . number_format($berat, 2, ',', '.') . ' kg) melebihi stok tersedia ('
                        . number_format($stok, 2, ',', '.') . ' kg).',
                ]);
            }

            $perubahan = $data['tipe'] === MutasiStok::TIPE_KELUAR ? -$berat : $berat;

            return MutasiStok::create([
                'jenis_sampah_id' => $data['jenis_sampah_id'],
                'tipe' => $data['tipe'],
                'berat' => $berat,
                'perubahan' => $perubahan,
                'stok_sebelum' => $stok,
                'stok_sesudah' => round($stok + $perubahan, 2),
                'alasan' => $data['alasan'],
                'tanggal' => $data['tanggal'],
                'dicatat_oleh' => Auth::id(),
            ]);
        });

        $label = $mutasi->tipe === MutasiStok::TIPE_MASUK ? 'Stok masuk' : 'Stok keluar';

        return redirect()->route('admin.stok.show', $jenis)
            ->with('success', "{$label} {$jenis->nama_jenis} sebesar " . number_format((float) $mutasi->berat, 2, ',', '.') . ' kg berhasil dicatat.');
    }

    // U — form stok opname
    public function opname(JenisSampah $jenisSampah)
    {
        return view('admin.stok.opname', [
            'jenisSampah' => $jenisSampah,
            'stokSistem' => MutasiStok::stokSaatIni($jenisSampah->id),
        ]);
    }

    // U — simpan hasil stok opname sebagai mutasi penyesuaian
    public function updateOpname(Request $request, JenisSampah $jenisSampah)
    {
        $data = $request->validate([
            'stok_fisik' => ['required', 'numeric', 'min:0', 'max:99999.99'],
            'alasan' => ['required', 'string', 'min:3', 'max:255'],
            'tanggal' => ['required', 'date', 'before_or_equal:today'],
        ], [
            'stok_fisik.required' => 'Stok fisik hasil penimbangan wajib diisi.',
            'stok_fisik.min' => 'Stok fisik tidak boleh negatif.',
            'alasan.required' => 'Alasan / keterangan opname wajib diisi.',
            'tanggal.before_or_equal' => 'Tanggal tidak boleh melebihi hari ini.',
        ]);

        $mutasi = DB::transaction(function () use ($data, $jenisSampah) {
            $sistem = MutasiStok::stokSaatIni($jenisSampah->id);
            $fisik = round((float) $data['stok_fisik'], 2);
            $selisih = round($fisik - $sistem, 2);

            return MutasiStok::create([
                'jenis_sampah_id' => $jenisSampah->id,
                'tipe' => MutasiStok::TIPE_PENYESUAIAN,
                'berat' => abs($selisih),
                'perubahan' => $selisih,
                'stok_sebelum' => $sistem,
                'stok_sesudah' => $fisik,
                'stok_fisik' => $fisik,
                'alasan' => $data['alasan'],
                'tanggal' => $data['tanggal'],
                'dicatat_oleh' => Auth::id(),
            ]);
        });

        $selisih = (float) $mutasi->perubahan;
        $pesan = $selisih == 0.0
            ? 'Stok opname dicatat: stok fisik sesuai dengan sistem.'
            : 'Stok opname dicatat: stok disesuaikan ' . ($selisih > 0 ? '+' : '−')
                . number_format(abs($selisih), 2, ',', '.') . ' kg menjadi '
                . number_format((float) $mutasi->stok_sesudah, 2, ',', '.') . ' kg.';

        return redirect()->route('admin.stok.show', $jenisSampah)->with('success', $pesan);
    }

    // D — hapus catatan mutasi stok
    public function destroy(MutasiStok $mutasi)
    {
        if ($mutasi->penjualan_id) {
            return back()->with('error', 'Catatan ini berasal dari penjualan ke pengepul. Ubah atau hapus lewat menu Penjualan ke Pengepul.');
        }

        $jenisSampahId = $mutasi->jenis_sampah_id;
        $stokSetelahHapus = round(MutasiStok::stokSaatIni($jenisSampahId) - (float) $mutasi->perubahan, 2);

        if ($stokSetelahHapus < 0) {
            return back()->with('error', 'Catatan tidak dapat dihapus karena stok akan menjadi negatif ('
                . number_format($stokSetelahHapus, 2, ',', '.') . ' kg). Hapus dulu catatan stok keluar yang terkait.');
        }

        $mutasi->delete();

        return back()->with('success', 'Catatan stok berhasil dihapus. Stok saat ini: '
            . number_format($stokSetelahHapus, 2, ',', '.') . ' kg.');
    }
}

