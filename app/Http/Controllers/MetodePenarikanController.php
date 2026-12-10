<?php

namespace App\Http\Controllers;

use App\Http\Requests\MetodePenarikanRequest;
use App\Models\MetodePenarikan;
use App\Models\PenarikanSaldo;
use Illuminate\Http\Request;

class MetodePenarikanController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->string('q')->trim()->toString();
        $kategori = $request->string('kategori')->trim()->toString();
        $status = $request->string('status')->trim()->toString();

        $metodeList = MetodePenarikan::query()
            ->when($q, function ($query) use ($q) {
                $query->where(function ($sub) use ($q) {
                    $sub->where('nama_metode', 'like', "%{$q}%")
                        ->orWhere('kategori', 'like', "%{$q}%")
                        ->orWhere('deskripsi', 'like', "%{$q}%");
                });
            })
            ->when(in_array($kategori, ['tunai', 'transfer', 'ewallet'], true), fn ($query) => $query->where('kategori', $kategori))
            ->when($status === 'aktif', fn ($query) => $query->where('status_aktif', true))
            ->when($status === 'nonaktif', fn ($query) => $query->where('status_aktif', false))
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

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

    public function rekap()
    {
        $rekapList = MetodePenarikan::query()
            ->withCount([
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

        return view('admin.metode-penarikan.rekap', compact(
            'rekapList',
            'totalDicairkan',
            'totalTransaksiSelesai'
        ));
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
        $metodePenarikan->update(['status_aktif' => !$metodePenarikan->status_aktif]);
        $label = $metodePenarikan->status_aktif ? 'Aktif' : 'Nonaktif';

        return back()->with('success', "Status metode \"{$metodePenarikan->nama_metode}\" diubah menjadi {$label}.");
    }

    public function destroy(MetodePenarikan $metodePenarikan)
    {
        $nama = $metodePenarikan->nama_metode;
        $metodePenarikan->delete();

        return redirect()->route('admin.metode-penarikan.index')
            ->with('success', "Metode penarikan \"{$nama}\" berhasil dihapus.");
    }

    /**
     * Halaman daftar metode penarikan aktif untuk Nasabah yang sudah login.
     */
    public function nasabahIndex(Request $request)
    {
        $kategori = $request->string('kategori')->trim()->toString();

        $metodeList = MetodePenarikan::query()
            ->where('status_aktif', true)
            ->when(in_array($kategori, ['tunai', 'transfer', 'ewallet'], true), fn ($query) => $query->where('kategori', $kategori))
            ->orderBy('minimal_tarik')
            ->get();

        return view('metode-penarikan.index', compact('metodeList', 'kategori'));
    }

    public function nasabahShow(MetodePenarikan $metodePenarikan)
    {
        if (!$metodePenarikan->status_aktif) {
            abort(404);
        }

        return view('metode-penarikan.show', ['metode' => $metodePenarikan]);
    }
}
