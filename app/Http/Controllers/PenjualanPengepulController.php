<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ExportsCsv;
use App\Models\JenisSampah;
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

    private function kurangiStok(JenisSampah $jenisSampah, float $beratKg): void
    {
        if ((float) $jenisSampah->stok_kg < $beratKg) {
            throw ValidationException::withMessages([
                'berat_kg' => 'Stok gudang tidak mencukupi. Stok tersedia: '
                    . number_format((float) $jenisSampah->stok_kg, 2, ',', '.') . ' kg.',
            ]);
        }

        $jenisSampah->decrement('stok_kg', $beratKg);
    }

    private function payloadPenjualan(array $data, ?int $petugasId = null): array
    {
        $berat = (float) $data['berat_kg'];
        $harga = (float) $data['harga_jual_per_kg'];
        $data['berat_kg'] = $berat;
        $data['harga_jual_per_kg'] = $harga;
        $data['total_pendapatan'] = round($berat * $harga, 2);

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
            'daftarPengepul' => Pengepul::orderBy('nama')->get(),
            'daftarJenisSampah' => JenisSampah::aktif()->orderBy('nama_jenis')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validatePenjualan($request);

        DB::transaction(function () use ($data) {
            $jenisSampah = JenisSampah::lockForUpdate()->findOrFail($data['jenis_sampah_id']);
            $this->kurangiStok($jenisSampah, (float) $data['berat_kg']);
            PenjualanPengepul::create($this->payloadPenjualan($data, Auth::id()));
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
            'daftarPengepul' => Pengepul::orderBy('nama')->get(),
            'daftarJenisSampah' => JenisSampah::orderBy('nama_jenis')->get(),
        ]);
    }

    public function update(Request $request, PenjualanPengepul $penjualan)
    {
        $data = $this->validatePenjualan($request);

        DB::transaction(function () use ($data, $penjualan) {
            $jenisLama = JenisSampah::lockForUpdate()->findOrFail($penjualan->jenis_sampah_id);
            $jenisLama->increment('stok_kg', (float) $penjualan->berat_kg);

            $jenisBaru = ((int) $data['jenis_sampah_id'] === (int) $jenisLama->id)
                ? $jenisLama->fresh()
                : JenisSampah::lockForUpdate()->findOrFail($data['jenis_sampah_id']);

            $this->kurangiStok($jenisBaru, (float) $data['berat_kg']);
            $penjualan->update($this->payloadPenjualan($data));
        });

        return redirect()
            ->route('admin.penjualan.show', $penjualan)
            ->with('success', 'Data penjualan berhasil diperbarui dan stok gudang telah disesuaikan.');
    }

    public function destroy(PenjualanPengepul $penjualan)
    {
        DB::transaction(function () use ($penjualan) {
            $jenisSampah = JenisSampah::lockForUpdate()->find($penjualan->jenis_sampah_id);
            if ($jenisSampah) {
                $jenisSampah->increment('stok_kg', (float) $penjualan->berat_kg);
            }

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
