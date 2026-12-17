<?php

namespace App\Http\Controllers;

use App\Models\Pengeluaran;
use Illuminate\Http\Request;

class PengeluaranController extends Controller
{
    private const DAFTAR_KATEGORI = [
        'Operasional Kantor',
        'BBM & Transportasi',
        'Pemeliharaan & Servis',
        'Konsumsi Kegiatan',
        'Peralatan & ATK',
        'Lainnya',
    ];

    private function buildFilteredQuery(Request $request)
    {
        $q = $request->string('q')->trim()->toString();
        $kategori = $request->string('kategori')->trim()->toString();
        $startDate = $request->string('start_date')->trim()->toString();
        $endDate = $request->string('end_date')->trim()->toString();

        $query = Pengeluaran::query();

        if ($q !== '') {
            $query->where(function ($sub) use ($q) {
                $sub->where('keterangan', 'like', "%{$q}%")
                    ->orWhere('kategori', 'like', "%{$q}%");
            });
        }

        if ($kategori !== '' && $kategori !== 'Semua') {
            $query->where('kategori', $kategori);
        }

        if ($startDate !== '') {
            $query->whereDate('tanggal', '>=', $startDate);
        }

        if ($endDate !== '') {
            $query->whereDate('tanggal', '<=', $endDate);
        }

        return [$query, $q, $kategori, $startDate, $endDate];
    }

    /**
     * Daftar pengeluaran operasional (P-13 - Read)
     */
    public function index(Request $request)
    {
        [$query, $q, $kategori, $startDate, $endDate] = $this->buildFilteredQuery($request);

        $isFiltered = $q !== '' || ($kategori !== '' && $kategori !== 'Semua') || $startDate !== '' || $endDate !== '';

        // Hitung total pengeluaran mengikuti filter aktif
        $totalNominal = (clone $query)->sum('nominal');
        $totalTransaksi = (clone $query)->count();
        $totalBulanIni = Pengeluaran::whereYear('tanggal', now()->year)
            ->whereMonth('tanggal', now()->month)
            ->sum('nominal');

        $ringkasanKategori = (clone $query)
            ->selectRaw('kategori, COUNT(*) as jumlah, SUM(nominal) as total')
            ->groupBy('kategori')
            ->orderByDesc('total')
            ->get();

        $pengeluaran = $query->orderBy('tanggal', 'desc')
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        $daftarKategori = self::DAFTAR_KATEGORI;

        return view('admin.pengeluaran.index', compact(
            'pengeluaran',
            'q',
            'kategori',
            'startDate',
            'endDate',
            'isFiltered',
            'totalNominal',
            'totalTransaksi',
            'totalBulanIni',
            'ringkasanKategori',
            'daftarKategori'
        ));
    }

    /**
     * Export laporan pengeluaran operasional ke CSV (P-13)
     */
    public function exportCsv(Request $request)
    {
        [$query] = $this->buildFilteredQuery($request);
        $items = $query->orderBy('tanggal', 'desc')->latest('id')->get();

        $filename = 'laporan-pengeluaran-' . now()->format('Ymd-His') . '.csv';

        return response()->streamDownload(function () use ($items) {
            $handle = fopen('php://output', 'w');
            // UTF-8 BOM agar Excel membaca karakter dengan benar
            fprintf($handle, chr(0xEF) . chr(0xBB) . chr(0xBF));
            fputcsv($handle, ['No', 'Tanggal', 'Kategori', 'Keterangan', 'Nominal (Rp)']);

            foreach ($items as $index => $item) {
                fputcsv($handle, [
                    $index + 1,
                    $item->tanggal?->format('Y-m-d') ?? $item->tanggal,
                    $item->kategori,
                    $item->keterangan ?? '-',
                    (int) $item->nominal,
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /**
     * Cetak laporan pengeluaran operasional (P-13)
     */
    public function cetak(Request $request)
    {
        [$query, $q, $kategori, $startDate, $endDate] = $this->buildFilteredQuery($request);

        $items = (clone $query)->orderBy('tanggal', 'desc')->latest('id')->get();
        $totalNominal = $items->sum('nominal');
        $ringkasanKategori = (clone $query)
            ->selectRaw('kategori, COUNT(*) as jumlah, SUM(nominal) as total')
            ->groupBy('kategori')
            ->orderByDesc('total')
            ->get();

        return view('admin.pengeluaran.cetak', compact(
            'items',
            'q',
            'kategori',
            'startDate',
            'endDate',
            'totalNominal',
            'ringkasanKategori'
        ));
    }

    /**
     * Form tambah pengeluaran (P-13 - Create)
     */
    public function create()
    {
        $daftarKategori = [
            'Operasional Kantor',
            'BBM & Transportasi',
            'Pemeliharaan & Servis',
            'Konsumsi Kegiatan',
            'Peralatan & ATK',
            'Lainnya'
        ];

        $pengeluaran = new Pengeluaran([
            'tanggal' => now()->format('Y-m-d')
        ]);

        return view('admin.pengeluaran.form', [
            'pengeluaran' => $pengeluaran,
            'isEdit' => false,
            'daftarKategori' => $daftarKategori
        ]);
    }

    /**
     * Simpan data pengeluaran baru (P-13 - Create)
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'tanggal' => ['required', 'date'],
            'kategori' => ['required', 'string', 'max:100'],
            'nominal' => ['required', 'numeric', 'min:1'],
            'keterangan' => ['nullable', 'string', 'max:500'],
        ]);

        Pengeluaran::create($data);

        return redirect()
            ->route('admin.pengeluaran.index')
            ->with('success', 'Data pengeluaran operasional berhasil dicatat.');
    }

    /**
     * Tampilkan detail pengeluaran (P-13 - Read detail)
     */
    public function show(Pengeluaran $pengeluaran)
    {
        return view('admin.pengeluaran.show', compact('pengeluaran'));
    }

    /**
     * Form ubah data pengeluaran (P-13 - Update)
     */
    public function edit(Pengeluaran $pengeluaran)
    {
        $daftarKategori = [
            'Operasional Kantor',
            'BBM & Transportasi',
            'Pemeliharaan & Servis',
            'Konsumsi Kegiatan',
            'Peralatan & ATK',
            'Lainnya'
        ];

        return view('admin.pengeluaran.form', [
            'pengeluaran' => $pengeluaran,
            'isEdit' => true,
            'daftarKategori' => $daftarKategori
        ]);
    }

    /**
     * Perbarui data pengeluaran (P-13 - Update)
     */
    public function update(Request $request, Pengeluaran $pengeluaran)
    {
        $data = $request->validate([
            'tanggal' => ['required', 'date'],
            'kategori' => ['required', 'string', 'max:100'],
            'nominal' => ['required', 'numeric', 'min:1'],
            'keterangan' => ['nullable', 'string', 'max:500'],
        ]);

        $pengeluaran->update($data);

        return redirect()
            ->route('admin.pengeluaran.show', $pengeluaran)
            ->with('success', 'Data pengeluaran operasional berhasil diperbarui.');
    }

    /**
     * Hapus data pengeluaran (P-13 - Delete)
     */
    public function destroy(Pengeluaran $pengeluaran)
    {
        $pengeluaran->delete();

        return redirect()
            ->route('admin.pengeluaran.index')
            ->with('success', 'Data pengeluaran operasional berhasil dihapus.');
    }
}
