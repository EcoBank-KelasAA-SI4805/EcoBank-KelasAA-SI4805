<?php

namespace App\Http\Controllers;

use App\Models\Reward;
use Illuminate\Http\Request;

class RewardController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->string('q')->trim()->toString();
        $status = $request->string('status')->trim()->toString();

        $rewards = Reward::query()
            ->when($q, function ($query) use ($q) {
                // Kelompokkan OR agar tidak bocor saat digabung filter status
                $query->where(function ($sub) use ($q) {
                    $sub->where('nama_reward', 'like', "%{$q}%")
                        ->orWhere('deskripsi', 'like', "%{$q}%");
                });
            })
            ->when($status === 'aktif', fn ($query) => $query->where('status_aktif', true))
            ->when($status === 'nonaktif', fn ($query) => $query->where('status_aktif', false))
            ->when($status === 'habis', fn ($query) => $query->where('stok', '<=', 0))
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        $totalReward = Reward::count();
        $totalAktif = Reward::where('status_aktif', true)->count();
        $totalStokHabis = Reward::where('stok', '<=', 0)->count();
        $totalStokUnit = (int) Reward::sum('stok');

        return view('admin.rewards.index', compact(
            'rewards',
            'q',
            'status',
            'totalReward',
            'totalAktif',
            'totalStokHabis',
            'totalStokUnit'
        ));
    }

    public function create()
    {
        return view('admin.rewards.form', [
            'reward' => new Reward(['status_aktif' => true]),
            'isEdit' => false,
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validateReward($request);
        $data['status_aktif'] = $request->has('status_aktif')
            ? $request->boolean('status_aktif')
            : true;

        Reward::create($data);

        return redirect()->route('admin.rewards.index')
            ->with('success', 'Reward baru berhasil ditambahkan ke katalog.');
    }

    public function show(Reward $reward)
    {
        return view('admin.rewards.show', compact('reward'));
    }

    public function edit(Reward $reward)
    {
        return view('admin.rewards.form', [
            'reward' => $reward,
            'isEdit' => true,
        ]);
    }

    public function update(Request $request, Reward $reward)
    {
        $data = $this->validateReward($request);
        $data['status_aktif'] = $request->boolean('status_aktif');

        $reward->update($data);

        return redirect()->route('admin.rewards.show', $reward)
            ->with('success', 'Data reward berhasil diperbarui.');
    }

    public function tambahStok(Request $request, Reward $reward)
    {
        $data = $request->validate([
            'jumlah_stok' => ['required', 'integer', 'min:1', 'max:10000'],
        ], [
            'jumlah_stok.required' => 'Jumlah stok tambahan wajib diisi.',
            'jumlah_stok.integer' => 'Jumlah stok tambahan harus berupa angka bulat.',
            'jumlah_stok.min' => 'Jumlah stok tambahan minimal 1 unit.',
            'jumlah_stok.max' => 'Jumlah stok tambahan maksimal 10.000 unit sekaligus.',
        ]);

        $reward->increment('stok', (int) $data['jumlah_stok']);
        $reward->refresh();

        return redirect()->route('admin.rewards.show', $reward)
            ->with('success', "Stok {$reward->nama_reward} bertambah {$data['jumlah_stok']} unit (total: {$reward->stok} unit).");
    }

    public function toggleStatus(Reward $reward)
    {
        $reward->update(['status_aktif' => !$reward->status_aktif]);
        $label = $reward->status_aktif ? 'Aktif' : 'Nonaktif';

        return back()->with('success', "Status reward \"{$reward->nama_reward}\" diubah menjadi {$label}.");
    }

    public function destroy(Reward $reward)
    {
        $nama = $reward->nama_reward;
        $reward->delete();

        return redirect()->route('admin.rewards.index')
            ->with('success', "Reward \"{$nama}\" berhasil dihapus dari katalog.");
    }

    /**
     * Halaman katalog reward untuk Nasabah & pengguna yang sudah login.
     */
    public function nasabahIndex(Request $request)
    {
        $q = $request->string('q')->trim()->toString();
        $ketersediaan = $request->string('ketersediaan')->trim()->toString();

        $rewards = Reward::query()
            ->where('status_aktif', true)
            ->when($q, function ($query) use ($q) {
                $query->where(function ($sub) use ($q) {
                    $sub->where('nama_reward', 'like', "%{$q}%")
                        ->orWhere('deskripsi', 'like', "%{$q}%");
                });
            })
            ->when($ketersediaan === 'tersedia', fn ($query) => $query->where('stok', '>', 0))
            ->orderByRaw('CASE WHEN stok > 0 THEN 0 ELSE 1 END')
            ->orderBy('poin_harga')
            ->paginate(12)
            ->withQueryString();

        return view('rewards.index', compact('rewards', 'q', 'ketersediaan'));
    }

    public function nasabahShow(Reward $reward)
    {
        if (!$reward->status_aktif) {
            abort(404);
        }

        return view('rewards.show', compact('reward'));
    }

    private function validateReward(Request $request): array
    {
        $validated = $request->validate([
            'nama_reward' => ['required', 'string', 'max:100'],
            'poin_harga' => ['required', 'integer', 'min:1'],
            'stok' => ['required', 'integer', 'min:0'],
            'deskripsi' => ['nullable', 'string', 'max:500'],
        ], [
            'nama_reward.required' => 'Nama reward wajib diisi.',
            'nama_reward.max' => 'Nama reward maksimal 100 karakter.',
            'poin_harga.required' => 'Poin yang dibutuhkan wajib diisi.',
            'poin_harga.integer' => 'Poin yang dibutuhkan harus berupa angka bulat.',
            'poin_harga.min' => 'Poin yang dibutuhkan minimal 1 poin.',
            'stok.required' => 'Jumlah stok wajib diisi.',
            'stok.integer' => 'Jumlah stok harus berupa angka bulat.',
            'stok.min' => 'Jumlah stok tidak boleh kurang dari 0.',
            'deskripsi.max' => 'Deskripsi maksimal 500 karakter.',
        ]);

        $validated['nama_reward'] = trim($validated['nama_reward']);
        $validated['deskripsi'] = isset($validated['deskripsi']) ? trim($validated['deskripsi']) : null;

        return $validated;
    }
}
