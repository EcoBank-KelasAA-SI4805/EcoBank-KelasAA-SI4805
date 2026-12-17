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

    private function buildFilteredQuery(Request $request): array
    {
        $q = trim((string) $request->input('q', ''));
        $kategori = trim((string) $request->input('kategori', ''));
        $startDate = trim((string) $request->input('start_date', ''));
        $endDate = trim((string) $request->input('end_date', ''));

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

    private function ringkasanKategori($query)
    {
        return (clone $query)
            ->selectRaw('kategori, COUNT(*) as jumlah, SUM(nominal) as total')
            ->groupBy('kategori')
            ->orderByDesc('total')
            ->get();
    }

    private function validatePengeluaran(Request $request): array
    {
        return $request->validate([
            'tanggal' => ['required', 'date'],
            'kategori' => ['required', 'string', 'max:100'],
            'nominal' => ['required', 'numeric', 'min:1'],
            'keterangan' => ['nullable', 'string', 'max:500'],
        ]);
    }

    /**
     * Daftar pengeluaran operasional (P-13 - Read)
     */
    public function index(Request $request)
    {
        [$query, $q, $kategori, $startDate, $endDate] = $this->buildFilteredQuery($request);

        $isFiltered = $q !== '' || ($kategori !== '' && $kategori !== 'Semua') || $startDate !== '' || $endDate !== '';
        $totalNominal = (clone $query)->sum('nominal');
        $totalTransaksi = (clone $query)->count();
        $totalBulanIni = Pengeluaran::whereYear('tanggal', now()->year)
            ->whereMonth('tanggal', now()->month)
            ->sum('nominal');
        $ringkasanKategori = $this->ringkasanKategori($query);

        $query->orderBy('tanggal', 'desc')->latest('id');
        $pengeluaran = $query->paginate(10);
        $pengeluaran->withQueryString();

        $daftarKategori = self::DAFTAR_KATEGORI;

        return view('admin.pengeluaran.index', compact(
            'pengeluaran', 'q', 'kategori', 'startDate', 'endDate',
            'isFiltered', 'totalNominal', 'totalTransaksi', 'totalBulanIni',
            'ringkasanKategori', 'daftarKategori'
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
            fprintf($handle, chr(0xEF) . chr(0xBB) . chr(0xBF));
            fputcsv($handle, ['No', 'Tanggal', 'Kategori', 'Keterangan', 'Nominal (Rp)']);

            foreach ($items as $index => $item) {
                fputcsv($handle, $item->toCsvRow($index + 1));
            }

            fclose($handle);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    /**
     * Cetak laporan pengeluaran operasional (P-13)
     */
    public function cetak(Request $request)
    {
        [$query, $q, $kategori, $startDate, $endDate] = $this->buildFilteredQuery($request);

        $items = (clone $query)->orderBy('tanggal', 'desc')->latest('id')->get();
        $totalNominal = $items->sum('nominal');
        $ringkasanKategori = $this->ringkasanKategori($query);

        return view('admin.pengeluaran.cetak', compact(
            'items', 'q', 'kategori', 'startDate', 'endDate', 'totalNominal', 'ringkasanKategori'
        ));
    }

    public function create()
    {
        return view('admin.pengeluaran.form', [
            'pengeluaran' => new Pengeluaran(['tanggal' => now()->format('Y-m-d')]),
            'isEdit' => false,
            'daftarKategori' => self::DAFTAR_KATEGORI,
        ]);
    }

    public function store(Request $request)
    {
        Pengeluaran::create($this->validatePengeluaran($request));

        return redirect()
            ->route('admin.pengeluaran.index')
            ->with('success', 'Data pengeluaran operasional berhasil dicatat.');
    }

    public function show(Pengeluaran $pengeluaran)
    {
        return view('admin.pengeluaran.show', compact('pengeluaran'));
    }

    public function edit(Pengeluaran $pengeluaran)
    {
        return view('admin.pengeluaran.form', [
            'pengeluaran' => $pengeluaran,
            'isEdit' => true,
            'daftarKategori' => self::DAFTAR_KATEGORI,
        ]);
    }

    public function update(Request $request, Pengeluaran $pengeluaran)
    {
        $pengeluaran->update($this->validatePengeluaran($request));

        return redirect()
            ->route('admin.pengeluaran.show', $pengeluaran)
            ->with('success', 'Data pengeluaran operasional berhasil diperbarui.');
    }

    public function destroy(Pengeluaran $pengeluaran)
    {
        $pengeluaran->delete();

        return redirect()
            ->route('admin.pengeluaran.index')
            ->with('success', 'Data pengeluaran operasional berhasil dihapus.');
    }
}
