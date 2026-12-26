<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ExportsCsv;
use App\Http\Controllers\Concerns\ReadsFilters;
use App\Http\Controllers\Concerns\TogglesActiveStatus;
use App\Http\Requests\MetodePenarikanRequest;
use App\Models\MetodePenarikan;
use App\Models\PenarikanSaldo;
use Illuminate\Http\Request;

class MetodePenarikanController extends Controller
{
    use ExportsCsv;
    use ReadsFilters;
    use TogglesActiveStatus;

    public function index(Request $request)
    {
        [$q, $kategori, $status] = $this->filterTeks($request, 'q', 'kategori', 'status');

        $metodeList = $this->queryTerfilter($q, $kategori, $status)->paginate(10);
        $metodeList->withQueryString();

        $totalMetode = MetodePenarikan::count();
        $totalAktif = MetodePenarikan::where('status_aktif', true)->count();
        $totalTunai = MetodePenarikan::where('kategori', 'tunai')->count();
        $totalDigital = MetodePenarikan::whereIn('kategori', ['transfer', 'ewallet'])->count();

        return view('admin.metode-penarikan.index', compact(
            'metodeList',
            'q',
            'kategori',
            'status',
            'totalMetode',
            'totalAktif',
            'totalTunai',
            'totalDigital'
        ));
    }

    public function exportCsv(Request $request)
    {
        [$q, $kategori, $status] = $this->filterTeks($request, 'q', 'kategori', 'status');
        $rows = $this->queryTerfilter($q, $kategori, $status)->get();

        return $this->streamCsvDownload(
            'metode-penarikan',
            ['No', 'Nama Metode', 'Kategori', 'Minimal Tarik (Rp)', 'Status', 'Deskripsi'],
            $rows
        );
    }

    public function rekap()
    {
        return view('admin.metode-penarikan.rekap', $this->dataRekap());
    }

    public function cetakRekap()
    {
        return view('admin.metode-penarikan.cetak-rekap', $this->dataRekap());
    }

    public function create()
    {
        return view('admin.metode-penarikan.form', [
            'metode' => new MetodePenarikan(['status_aktif' => true]),
            'isEdit' => false,
        ]);
    }

    public function store(MetodePenarikanRequest $request)
    {
        $data = $request->payload();
        $data['status_aktif'] = $request->has('status_aktif')
            ? $request->boolean('status_aktif')
            : true;

        MetodePenarikan::create($data);

        return redirect()->route('admin.metode-penarikan.index')
            ->with('success', 'Metode penarikan berhasil ditambahkan.');
    }

    public function show(MetodePenarikan $metodePenarikan)
    {
        return view('admin.metode-penarikan.show', ['metode' => $metodePenarikan]);
    }

    public function edit(MetodePenarikan $metodePenarikan)
    {
        return view('admin.metode-penarikan.form', [
            'metode' => $metodePenarikan,
            'isEdit' => true,
        ]);
    }

    public function update(MetodePenarikanRequest $request, MetodePenarikan $metodePenarikan)
    {
        $data = $request->payload();
        $data['status_aktif'] = $request->boolean('status_aktif');

        $metodePenarikan->update($data);

        return redirect()->route('admin.metode-penarikan.show', $metodePenarikan)
            ->with('success', 'Data metode penarikan berhasil diperbarui.');
    }

    public function toggleStatus(MetodePenarikan $metodePenarikan)
    {
        return back()->with('success', $this->toggleModelStatus($metodePenarikan, 'metode', 'nama_metode'));
    }

    public function destroy(MetodePenarikan $metodePenarikan)
    {
        if ($metodePenarikan->penarikanSaldo()->exists()) {
            return back()->with('error', 'Metode penarikan tidak dapat dihapus karena sudah dipakai pada penarikan saldo. Nonaktifkan saja.');
        }

        $nama = $metodePenarikan->nama_metode;
        $metodePenarikan->delete();

        return redirect()->route('admin.metode-penarikan.index')
            ->with('success', "Metode penarikan \"{$nama}\" berhasil dihapus.");
    }

    public function nasabahIndex(Request $request)
    {
        [$kategori] = $this->filterTeks($request, 'kategori');

        $metodeList = MetodePenarikan::aktif()
            ->filterKategori($kategori)
            ->orderBy('minimal_tarik')
            ->get();

        return view('metode-penarikan.index', compact('metodeList', 'kategori'));
    }

    public function nasabahShow(MetodePenarikan $metodePenarikan)
    {
        abort_if(!$metodePenarikan->status_aktif, 404);

        return view('metode-penarikan.show', ['metode' => $metodePenarikan]);
    }

    private function queryTerfilter(string $q, string $kategori, string $status)
    {
        return MetodePenarikan::cari($q)
            ->filterKategori($kategori)
            ->filterStatus($status)
            ->latest('id');
    }

    private function dataRekap(): array
    {
        $rekapList = MetodePenarikan::withCount([
            'penarikanSaldo as total_pengajuan',
            'penarikanSaldo as jumlah_diajukan' => fn ($query) => $query->where('status', 'diajukan'),
            'penarikanSaldo as jumlah_selesai' => fn ($query) => $query->where('status', 'selesai'),
        ])
            ->withSum([
                'penarikanSaldo as nominal_dicairkan' => fn ($query) => $query->where('status', 'selesai'),
            ], 'jumlah')
            ->orderByDesc('nominal_dicairkan')
            ->get();

        $totalDicairkan = (float) PenarikanSaldo::where('status', 'selesai')->sum('jumlah');
        $totalTransaksiSelesai = PenarikanSaldo::where('status', 'selesai')->count();

        return compact('rekapList', 'totalDicairkan', 'totalTransaksiSelesai');
    }
}