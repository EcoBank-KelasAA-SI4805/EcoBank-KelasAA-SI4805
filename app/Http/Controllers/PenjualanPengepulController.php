<?php

namespace App\Http\Controllers;

use App\Models\JenisSampah;
use App\Models\Pengepul;
use App\Models\PenjualanPengepul;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PenjualanPengepulController extends Controller
{
    /**
     * Bangun query terfilter untuk daftar penjualan (P-17)
     */
    private function buildFilteredQuery(Request $request)
    {
        $q = $request->string('q')->trim()->toString();
        $pengepulId = $request->string('pengepul_id')->trim()->toString();
        $jenisSampahId = $request->string('jenis_sampah_id')->trim()->toString();
        $startDate = $request->string('start_date')->trim()->toString();
        $endDate = $request->string('end_date')->trim()->toString();

        $query = PenjualanPengepul::with(['pengepul', 'jenisSampah', 'petugas']);

        if ($q !== '') {
            $query->where(function ($sub) use ($q) {
                $sub->where('catatan', 'like', "%{$q}%")
                    ->orWhereHas('pengepul', fn ($p) => $p->where('nama', 'like', "%{$q}%"))
                    ->orWhereHas('jenisSampah', fn ($j) => $j->where('nama_jenis', 'like', "%{$q}%"));
            });
        }

        if ($pengepulId !== '' && $pengepulId !== 'Semua') {
            $query->where('pengepul_id', $pengepulId);
        }

        if ($jenisSampahId !== '' && $jenisSampahId !== 'Semua') {
            $query->where('jenis_sampah_id', $jenisSampahId);
        }

        if ($startDate !== '') {
            $query->whereDate('tanggal_penjualan', '>=', $startDate);
        }

        if ($endDate !== '') {
            $query->whereDate('tanggal_penjualan', '<=', $endDate);
        }

        return [$query, $q, $pengepulId, $jenisSampahId, $startDate, $endDate];
    }

    /**
     * Daftar penjualan ke pengepul (P-17 - Read)
     */
    public function index(Request $request)
    {
        [$query, $q, $pengepulId, $jenisSampahId, $startDate, $endDate] = $this->buildFilteredQuery($request);

        $isFiltered = $q !== ''
            || ($pengepulId !== '' && $pengepulId !== 'Semua')
            || ($jenisSampahId !== '' && $jenisSampahId !== 'Semua')
            || $startDate !== ''
            || $endDate !== '';

        $totalPendapatan = (clone $query)->sum('total_pendapatan');
        $totalBerat = (clone $query)->sum('berat_kg');
        $totalTransaksi = (clone $query)->count();

        $penjualan = $query->orderBy('tanggal_penjualan', 'desc')
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        $daftarPengepul = Pengepul::orderBy('nama')->get();
        $daftarJenisSampah = JenisSampah::orderBy('nama_jenis')->get();

        return view('admin.penjualan.index', compact(
            'penjualan',
            'q',
            'pengepulId',
            'jenisSampahId',
            'startDate',
            'endDate',
            'isFiltered',
            'totalPendapatan',
            'totalBerat',
            'totalTransaksi',
            'daftarPengepul',
            'daftarJenisSampah'
        ));
    }

    /**
     * Form catat penjualan ke pengepul (P-17 - Create)
     */
    public function create()
    {
        $penjualan = new PenjualanPengepul([
            'tanggal_penjualan' => now()->format('Y-m-d'),
        ]);

        $daftarPengepul = Pengepul::orderBy('nama')->get();
        $daftarJenisSampah = JenisSampah::aktif()->orderBy('nama_jenis')->get();

        return view('admin.penjualan.form', [
            'penjualan' => $penjualan,
            'isEdit' => false,
            'daftarPengepul' => $daftarPengepul,
            'daftarJenisSampah' => $daftarJenisSampah,
        ]);
    }

    /**
     * Simpan penjualan baru dan kurangi stok gudang secara atomik (P-17 - Create)
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'pengepul_id' => ['required', 'integer', 'exists:pengepul,id'],
            'jenis_sampah_id' => ['required', 'integer', 'exists:jenis_sampah,id'],
            'tanggal_penjualan' => ['required', 'date'],
            'berat_kg' => ['required', 'numeric', 'gt:0'],
            'harga_jual_per_kg' => ['required', 'numeric', 'gt:0'],
            'catatan' => ['nullable', 'string', 'max:500'],
        ]);

        DB::transaction(function () use ($data) {
            $jenisSampah = JenisSampah::lockForUpdate()->findOrFail($data['jenis_sampah_id']);

            if ((float) $jenisSampah->stok_kg < (float) $data['berat_kg']) {
                throw ValidationException::withMessages([
                    'berat_kg' => 'Stok gudang tidak mencukupi. Stok tersedia: '
                        . number_format((float) $jenisSampah->stok_kg, 2, ',', '.') . ' kg.',
                ]);
            }

            $jenisSampah->decrement('stok_kg', (float) $data['berat_kg']);

            PenjualanPengepul::create([
                'pengepul_id' => $data['pengepul_id'],
                'jenis_sampah_id' => $data['jenis_sampah_id'],
                'petugas_id' => Auth::id(),
                'tanggal_penjualan' => $data['tanggal_penjualan'],
                'berat_kg' => $data['berat_kg'],
                'harga_jual_per_kg' => $data['harga_jual_per_kg'],
                'total_pendapatan' => round((float) $data['berat_kg'] * (float) $data['harga_jual_per_kg'], 2),
                'catatan' => $data['catatan'] ?? null,
            ]);
        });

        return redirect()
            ->route('admin.penjualan.index')
            ->with('success', 'Penjualan ke pengepul berhasil dicatat dan stok gudang telah diperbarui.');
    }

    /**
     * Tampilkan detail penjualan ke pengepul (P-17 - Read detail)
     */
    public function show(PenjualanPengepul $penjualan)
    {
        $penjualan->load(['pengepul', 'jenisSampah', 'petugas']);

        return view('admin.penjualan.show', compact('penjualan'));
    }
}
