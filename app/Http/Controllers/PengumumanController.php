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

    /**
     * Daftar pengumuman (P-14 - Read)
     */
    public function index(Request $request)
    {
        $q = $request->string('q')->trim()->toString();
        $status = $request->string('status')->trim()->toString();
        $kategori = $request->string('kategori')->trim()->toString();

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

        $pengumuman = $query->orderByDesc('is_pinned')
            ->orderBy('tanggal_tayang', 'desc')
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        $totalPengumuman = Pengumuman::count();
        $totalTayang = Pengumuman::whereDate('tanggal_tayang', '<=', now()->toDateString())->count();
        $totalTerjadwal = Pengumuman::whereDate('tanggal_tayang', '>', now()->toDateString())->count();
        $daftarKategori = self::DAFTAR_KATEGORI;

        return view('admin.pengumuman.index', compact(
            'pengumuman',
            'q',
            'status',
            'kategori',
            'daftarKategori',
            'totalPengumuman',
            'totalTayang',
            'totalTerjadwal'
        ));
    }

    /**
     * Form buat pengumuman baru (P-14 - Create)
     */
    public function create()
    {
        $pengumuman = new Pengumuman([
            'tanggal_tayang' => now()->format('Y-m-d')
        ]);

        return view('admin.pengumuman.form', [
            'pengumuman' => $pengumuman,
            'isEdit' => false
        ]);
    }

    /**
     * Simpan pengumuman baru (P-14 - Create)
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'judul' => ['required', 'string', 'max:150'],
            'kategori' => ['nullable', 'string', 'max:50'],
            'tanggal_tayang' => ['required', 'date'],
            'isi' => ['required', 'string', 'max:3000'],
        ]);

        $data['kategori'] = $data['kategori'] ?: self::KATEGORI_DEFAULT;
        $data['is_pinned'] = $request->boolean('is_pinned');

        Pengumuman::create($data);

        return redirect()
            ->route('admin.pengumuman.index')
            ->with('success', 'Pengumuman berhasil diterbitkan.');
    }

    /**
     * Tampilkan detail pengumuman (P-14 - Read detail)
     */
    public function show(Pengumuman $pengumuman)
    {
        return view('admin.pengumuman.show', compact('pengumuman'));
    }

    /**
     * Form edit pengumuman (P-14 - Update)
     */
    public function edit(Pengumuman $pengumuman)
    {
        return view('admin.pengumuman.form', [
            'pengumuman' => $pengumuman,
            'isEdit' => true
        ]);
    }

    /**
     * Perbarui pengumuman (P-14 - Update)
     */
    public function update(Request $request, Pengumuman $pengumuman)
    {
        $data = $request->validate([
            'judul' => ['required', 'string', 'max:150'],
            'kategori' => ['nullable', 'string', 'max:50'],
            'tanggal_tayang' => ['required', 'date'],
            'isi' => ['required', 'string', 'max:3000'],
        ]);

        $data['kategori'] = $data['kategori'] ?: self::KATEGORI_DEFAULT;
            $data['is_pinned'] = $request->boolean('is_pinned');

        $pengumuman->update($data);

        return redirect()
            ->route('admin.pengumuman.show', $pengumuman)
            ->with('success', 'Data pengumuman berhasil diperbarui.');
    }

    /**
     * Toggle pin pengumuman penting (P-14)
     */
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

    /**
     * Hapus pengumuman (P-14 - Delete)
     */
    public function destroy(Pengumuman $pengumuman)
    {
        $pengumuman->delete();

        return redirect()
            ->route('admin.pengumuman.index')
            ->with('success', 'Pengumuman berhasil dihapus.');
    }

    /**
     * Tampilan pengumuman untuk Nasabah / Publik (hanya yang sudah tayang)
     */
    public function publicIndex(Request $request)
    {
        $q = $request->string('q')->trim()->toString();

        $query = Pengumuman::query()
            ->whereDate('tanggal_tayang', '<=', now()->toDateString());

        if ($q !== '') {
            $query->where(function ($sub) use ($q) {
                $sub->where('judul', 'like', "%{$q}%")
                    ->orWhere('isi', 'like', "%{$q}%");
            });
        }

        $pengumuman = $query->orderByDesc('is_pinned')
            ->orderBy('tanggal_tayang', 'desc')
            ->paginate(9)
            ->withQueryString();

        return view('pengumuman.index', compact('pengumuman', 'q'));
    }

    /**
     * Detail pengumuman untuk Nasabah / Publik
     */
    public function publicShow(Pengumuman $pengumuman)
    {
        abort_if(!$pengumuman->is_tayang, 404);

        return view('pengumuman.show', compact('pengumuman'));
    }
}
