<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ExportsCsv;
use App\Models\JenisSampah;
use App\Models\MutasiStok;
use App\Models\Pengepul;
use App\Models\PenjualanPengepul;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PenjualanPengepulController extends Controller
{
    use ExportsCsv;

    private function buildFilteredQuery(Request $request): array
    {
        $q = trim((string) $request->input('q', ''));
        $pengepulId = trim((string) $request->input('pengepul_id', ''));
        $jenisSampahId = trim((string) $request->input('jenis_sampah_id', ''));
        $startDate = trim((string) $request->input('start_date', ''));
        $endDate = trim((string) $request->input('end_date', ''));

        $query = PenjualanPengepul::with(['pengepul', 'jenisSampah', 'petugas'])
            ->filter([
                'q' => $q,
                'pengepul_id' => $pengepulId,
                'jenis_sampah_id' => $jenisSampahId,
                'start_date' => $startDate,
                'end_date' => $endDate,
            ]);

        return [$query, $q, $pengepulId, $jenisSampahId, $startDate, $endDate];
    }

    private function validatePenjualan(Request $request): array
    {
        return $request->validate([
            'pengepul_id' => ['required', 'integer', 'exists:pengepul,id'],
            'jenis_sampah_id' => ['required', 'integer', 'exists:jenis_sampah,id'],
            'tanggal_penjualan' => ['required', 'date'],
            'berat_kg' => ['required', 'numeric', 'gt:0'],
            'harga_jual_per_kg' => ['required', 'numeric', 'gt:0'],
            'catatan' => ['nullable', 'string', 'max:500'],
        ]);
    }

    /**
     * Catat penjualan sebagai stok keluar di Stok Gudang (P-19), supaya stok hanya
     * punya satu sumber. Catatan lama penjualan yang sama diganti.
     */
    private function catatStokKeluar(PenjualanPengepul $penjualan): void
    {
        JenisSampah::lockForUpdate()->findOrFail($penjualan->jenis_sampah_id);
        MutasiStok::where('penjualan_id', $penjualan->id)->delete();

        $stok = MutasiStok::stokSaatIni((int) $penjualan->jenis_sampah_id);
        $berat = round((float) $penjualan->berat_kg, 2);

        if ($stok < $berat) {
            throw ValidationException::withMessages([
                'berat_kg' => 'Stok gudang tidak mencukupi. Stok tersedia: '
                    . number_format($stok, 2, ',', '.') . ' kg.',
            ]);
        }

        MutasiStok::create([
            'jenis_sampah_id' => $penjualan->jenis_sampah_id,
            'tipe' => MutasiStok::TIPE_KELUAR,
            'berat' => $berat,
            'perubahan' => -$berat,
            'stok_sebelum' => $stok,
            'stok_sesudah' => round($stok - $berat, 2),
            'alasan' => 'Penjualan ke pengepul #' . $penjualan->id,
            'tanggal' => $penjualan->tanggal_penjualan,
            'dicatat_oleh' => Auth::id(),
            'penjualan_id' => $penjualan->id,
        ]);
    }

    private function stokMap()
    {
        return MutasiStok::ringkasanPerJenis()->map(fn ($r) => $r['stok']);
    }

    private function payloadPenjualan(array $data, ?int $petugasId = null): array
    {
        $data['total_pendapatan'] = PenjualanPengepul::hitungTotal((float) $data['berat_kg'], (float) $data['harga_jual_per_kg']);

        if ($petugasId !== null) {
            $data['petugas_id'] = $petugasId;
        }

        return $data;
    }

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

        $query->orderBy('tanggal_penjualan', 'desc')->latest('id');
        $penjualan = $query->paginate(10);
        $penjualan->withQueryString();

        $daftarPengepul = Pengepul::orderBy('nama')->get();
        $daftarJenisSampah = JenisSampah::orderBy('nama_jenis')->get();

        return view('admin.penjualan.index', compact(
            'penjualan', 'q', 'pengepulId', 'jenisSampahId', 'startDate', 'endDate',
            'isFiltered', 'totalPendapatan', 'totalBerat', 'totalTransaksi',
            'daftarPengepul', 'daftarJenisSampah'
        ));
    }

    public function create()
    {
        return view('admin.penjualan.form', [
            'penjualan' => new PenjualanPengepul(['tanggal_penjualan' => now()->format('Y-m-d')]),
            'isEdit' => false,
            'stokMap' => $this->stokMap(),
            'daftarPengepul' => Pengepul::orderBy('nama')->get(),
            'daftarJenisSampah' => JenisSampah::aktif()->orderBy('nama_jenis')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validatePenjualan($request);

        DB::transaction(function () use ($data) {
            $this->catatStokKeluar(PenjualanPengepul::create($this->payloadPenjualan($data, Auth::id())));
        });

        return redirect()
            ->route('admin.penjualan.index')
            ->with('success', 'Penjualan ke pengepul berhasil dicatat dan stok gudang telah diperbarui.');
    }

    public function show(PenjualanPengepul $penjualan)
    {
        $penjualan->load(['pengepul', 'jenisSampah', 'petugas']);

        return view('admin.penjualan.show', compact('penjualan'));
    }

    public function edit(PenjualanPengepul $penjualan)
    {
        return view('admin.penjualan.form', [
            'penjualan' => $penjualan,
            'isEdit' => true,
            'stokMap' => $this->stokMap(),
            'daftarPengepul' => Pengepul::orderBy('nama')->get(),
            'daftarJenisSampah' => JenisSampah::orderBy('nama_jenis')->get(),
        ]);
    }

    public function update(Request $request, PenjualanPengepul $penjualan)
    {
        $data = $this->validatePenjualan($request);

        DB::transaction(function () use ($data, $penjualan) {
            $penjualan->update($this->payloadPenjualan($data));
            $this->catatStokKeluar($penjualan);
        });

        return redirect()
            ->route('admin.penjualan.show', $penjualan)
            ->with('success', 'Data penjualan berhasil diperbarui dan stok gudang telah disesuaikan.');
    }

    public function destroy(PenjualanPengepul $penjualan)
    {
        DB::transaction(function () use ($penjualan) {
            MutasiStok::where('penjualan_id', $penjualan->id)->delete();
            $penjualan->delete();
        });

        return redirect()
            ->route('admin.penjualan.index')
            ->with('success', 'Data penjualan berhasil dihapus dan stok gudang telah dikembalikan.');
    }

    public function exportCsv(Request $request)
    {
        [$query] = $this->buildFilteredQuery($request);
        $items = $query->orderBy('tanggal_penjualan', 'desc')->latest('id')->get();

        return $this->streamCsvDownload(
            'laporan-penjualan-pengepul',
            ['No', 'Tanggal', 'Pengepul', 'Jenis Sampah', 'Berat (kg)', 'Harga Jual/kg (Rp)', 'Total Pendapatan (Rp)', 'Catatan'],
            $items
        );
    }

    public function cetak(Request $request)
    {
        [$query, $q, $pengepulId, $jenisSampahId, $startDate, $endDate] = $this->buildFilteredQuery($request);
        $items = $query->orderBy('tanggal_penjualan', 'desc')->latest('id')->get();
        $totalPendapatan = $items->sum('total_pendapatan');
        $totalBerat = $items->sum('berat_kg');

        return view('admin.penjualan.cetak', compact(
            'items', 'q', 'pengepulId', 'jenisSampahId', 'startDate', 'endDate', 'totalPendapatan', 'totalBerat'
        ));
    }
}
