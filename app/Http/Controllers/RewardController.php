<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ExportsCsv;
use App\Http\Controllers\Concerns\ReadsFilters;
use App\Http\Controllers\Concerns\TogglesActiveStatus;
use App\Http\Requests\RewardRequest;
use App\Models\Reward;
use Illuminate\Http\Request;

class RewardController extends Controller
{
    use ExportsCsv;
    use ReadsFilters;
    use TogglesActiveStatus;

    public function index(Request $request)
    {
        [$q, $status] = $this->filterTeks($request, 'q', 'status');

        $rewards = $this->queryTerfilter($q, $status)->paginate(10);
        $rewards->withQueryString();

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

    public function exportCsv(Request $request)
    {
        [$q, $status] = $this->filterTeks($request, 'q', 'status');
        $rows = $this->queryTerfilter($q, $status)->get();

        return $this->streamCsvDownload(
            'katalog-reward',
            ['No', 'Nama Reward', 'Poin', 'Stok', 'Status', 'Deskripsi'],
            $rows
        );
    }

    public function cetakLaporan(Request $request)
    {
        [$q, $status] = $this->filterTeks($request, 'q', 'status');
        $items = $this->queryTerfilter($q, $status)->get();
        $totalStok = (int) $items->sum('stok');
        $totalAktif = $items->where('status_aktif', true)->count();

        return view('admin.rewards.cetak', compact('items', 'q', 'status', 'totalStok', 'totalAktif'));
    }

    public function create()
    {
        return view('admin.rewards.form', [
            'reward' => new Reward(['status_aktif' => true]),
            'isEdit' => false,
        ]);
    }

    public function store(RewardRequest $request)
    {
        $data = $request->payload();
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

    public function update(RewardRequest $request, Reward $reward)
    {
        $data = $request->payload();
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
            'jumlah_stok.integer'  => 'Jumlah stok tambahan harus berupa angka bulat.',
            'jumlah_stok.min'      => 'Jumlah stok tambahan minimal 1 unit.',
            'jumlah_stok.max'      => 'Jumlah stok tambahan maksimal 10.000 unit sekaligus.',
        ]);

        $reward->increment('stok', (int) $data['jumlah_stok']);
        $reward->refresh();

        return redirect()->route('admin.rewards.show', $reward)
            ->with('success', "Stok {$reward->nama_reward} bertambah {$data['jumlah_stok']} unit (total: {$reward->stok} unit).");
    }

    public function toggleStatus(Reward $reward)
    {
        return back()->with('success', $this->toggleModelStatus($reward, 'reward', 'nama_reward'));
    }

    public function destroy(Reward $reward)
    {
        if ($reward->penukaran()->exists()) {
            return back()->with('error', 'Reward tidak dapat dihapus karena sudah pernah ditukar nasabah. Nonaktifkan saja.');
        }

        $nama = $reward->nama_reward;
        $reward->delete();

        return redirect()->route('admin.rewards.index')
            ->with('success', "Reward \"{$nama}\" berhasil dihapus dari katalog.");
    }

    public function nasabahIndex(Request $request)
    {
        [$q, $ketersediaan] = $this->filterTeks($request, 'q', 'ketersediaan');

        $rewards = Reward::aktif()
            ->cari($q)
            ->when($ketersediaan === 'tersedia', fn ($query) => $query->where('stok', '>', 0))
            ->orderByRaw('CASE WHEN stok > 0 THEN 0 ELSE 1 END')
            ->orderBy('poin_harga')
            ->paginate(12);
        $rewards->withQueryString();

        return view('rewards.index', compact('rewards', 'q', 'ketersediaan'));
    }

    public function nasabahShow(Reward $reward)
    {
        if (!$reward->status_aktif) {
            abort(404);
        }

        return view('rewards.show', compact('reward'));
    }

    private function queryTerfilter(string $q, string $status)
    {
        return Reward::cari($q)->filterStatus($status)->latest('id');
    }
}
