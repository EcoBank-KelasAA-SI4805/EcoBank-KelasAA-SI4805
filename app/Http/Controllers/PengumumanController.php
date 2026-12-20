<?php

namespace App\Http\Controllers;

use App\Models\Pengumuman;
use Illuminate\Http\Request;

class PengumumanController extends Controller
{
    private const KATEGORI_DEFAULT = 'Info Umum';

    private const DAFTAR_KATEGORI = [
        self::KATEGORI_DEFAULT,
        'Jadwal',
        'Promo',
        'Kegiatan',
        'Penting',
    ];

    private function buildAdminQuery(Request $request): array
    {
        $q = trim((string) $request->input('q', ''));
        $status = trim((string) $request->input('status', ''));
        $kategori = trim((string) $request->input('kategori', ''));

        $query = Pengumuman::query();

        if ($q !== '') {
            $query->where(function ($sub) use ($q) {
                $sub->where('judul', 'like', "%{$q}%")
                    ->orWhere('isi', 'like', "%{$q}%");
            });
        }

        if ($status === 'tayang') {
            $query->whereDate('tanggal_tayang', '<=', now()->toDateString());
        } elseif ($status === 'terjadwal') {
            $query->whereDate('tanggal_tayang', '>', now()->toDateString());
        }

        if ($kategori !== '' && $kategori !== 'Semua') {
            $query->where('kategori', $kategori);
        }

        return [$query, $q, $status, $kategori];
    }

    private function validatePengumuman(Request $request): array
    {
        $data = $request->validate([
            'judul' => ['required', 'string', 'max:150'],
            'kategori' => ['nullable', 'string', 'max:50'],
            'tanggal_tayang' => ['required', 'date'],
            'isi' => ['required', 'string', 'max:3000'],
        ]);

        $data['kategori'] = $data['kategori'] ?: self::KATEGORI_DEFAULT;
        $data['is_pinned'] = $request->boolean('is_pinned');

        return $data;
    }

    public function index(Request $request)
    {
        [$query, $q, $status, $kategori] = $this->buildAdminQuery($request);

        $query->orderByDesc('is_pinned')->orderBy('tanggal_tayang', 'desc')->latest('id');
        $pengumuman = $query->paginate(10);
        $pengumuman->withQueryString();

        $totalPengumuman = Pengumuman::count();
        $totalTayang = Pengumuman::whereDate('tanggal_tayang', '<=', now()->toDateString())->count();
        $totalTerjadwal = Pengumuman::whereDate('tanggal_tayang', '>', now()->toDateString())->count();
        $daftarKategori = self::DAFTAR_KATEGORI;

        return view('admin.pengumuman.index', compact(
            'pengumuman', 'q', 'status', 'kategori', 'daftarKategori',
            'totalPengumuman', 'totalTayang', 'totalTerjadwal'
        ));
    }

    public function create()
    {
        return view('admin.pengumuman.form', [
            'pengumuman' => new Pengumuman(['tanggal_tayang' => now()->format('Y-m-d')]),
            'isEdit' => false,
        ]);
    }

    public function store(Request $request)
    {
        Pengumuman::create($this->validatePengumuman($request));

        return redirect()
            ->route('admin.pengumuman.index')
            ->with('success', 'Pengumuman berhasil diterbitkan.');
    }

    public function show(Pengumuman $pengumuman)
    {
        return view('admin.pengumuman.show', compact('pengumuman'));
    }

    public function edit(Pengumuman $pengumuman)
    {
        return view('admin.pengumuman.form', [
            'pengumuman' => $pengumuman,
            'isEdit' => true,
        ]);
    }

    public function update(Request $request, Pengumuman $pengumuman)
    {
        $pengumuman->update($this->validatePengumuman($request));

        return redirect()
            ->route('admin.pengumuman.show', $pengumuman)
            ->with('success', 'Data pengumuman berhasil diperbarui.');
    }

    public function togglePin(Pengumuman $pengumuman)
    {
        $pengumuman->update(['is_pinned' => !$pengumuman->is_pinned]);

        return back()->with(
            'success',
            $pengumuman->is_pinned
                ? 'Pengumuman berhasil disematkan (Pin).'
                : 'Sematkan (Pin) pengumuman dilepas.'
        );
    }

    public function destroy(Pengumuman $pengumuman)
    {
        $pengumuman->delete();

        return redirect()
            ->route('admin.pengumuman.index')
            ->with('success', 'Pengumuman berhasil dihapus.');
    }

    public function publicIndex(Request $request)
    {
        $q = trim((string) $request->input('q', ''));
        $query = Pengumuman::query()->whereDate('tanggal_tayang', '<=', now()->toDateString());

        if ($q !== '') {
            $query->where(function ($sub) use ($q) {
                $sub->where('judul', 'like', "%{$q}%")
                    ->orWhere('isi', 'like', "%{$q}%");
            });
        }

        $query->orderByDesc('is_pinned')->orderBy('tanggal_tayang', 'desc');
        $pengumuman = $query->paginate(9);
        $pengumuman->withQueryString();

        return view('pengumuman.index', compact('pengumuman', 'q'));
    }

    public function publicShow(Pengumuman $pengumuman)
    {
        abort_if(!$pengumuman->is_tayang, 404);

        return view('pengumuman.show', compact('pengumuman'));
    }
}
