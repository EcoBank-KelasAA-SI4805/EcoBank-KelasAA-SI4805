<?php

namespace App\Http\Controllers;

use App\Models\Nasabah;
use App\Models\PenukaranReward;
use App\Models\Reward;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PenukaranRewardController extends Controller
{
    // R: riwayat milik nasabah
    public function nasabahIndex(Request $request)
    {
        $penukaran = PenukaranReward::with('reward')
            ->where('nasabah_id', $request->user()->id)
            ->latest('id')
            ->paginate(10);

        return view('penukaran.index', compact('penukaran'));
    }

    // C: tukar reward
    public function store(Request $request, Reward $reward)
    {
        abort_unless($request->user()->isNasabah(), 403);

        DB::transaction(function () use ($request, $reward) {
            $nasabah = Nasabah::lockForUpdate()->findOrFail($request->user()->id);
            $reward = Reward::lockForUpdate()->findOrFail($reward->id);

            if (! $reward->status_aktif || $reward->stok < 1) {
                throw ValidationException::withMessages(['reward' => 'Reward tidak tersedia.']);
            }

            if ($nasabah->poin < $reward->poin_harga) {
                throw ValidationException::withMessages(['reward' => 'Poin kamu tidak cukup.']);
            }

            $nasabah->decrement('poin', $reward->poin_harga);
            $reward->decrement('stok');

            PenukaranReward::create([
                'nasabah_id' => $nasabah->id,
                'reward_id' => $reward->id,
                'poin_dipakai' => $reward->poin_harga,
                'status' => 'diproses',
            ]);
        });

        return redirect()->route('penukaran.index')->with('success', 'Reward berhasil ditukar.');
    }

    // D: nasabah membatalkan miliknya
    public function batal(Request $request, PenukaranReward $penukaran)
    {
        abort_unless($penukaran->nasabah_id === $request->user()->id, 403);
        $this->prosesStatus($penukaran, 'batal');

        return back()->with('success', 'Penukaran dibatalkan.');
    }

    // R: semua penukaran (admin/petugas)
    public function index()
    {
        $penukaran = PenukaranReward::with(['nasabah', 'reward'])->latest('id')->paginate(10);

        return view('admin.penukaran.index', compact('penukaran'));
    }

    // U: ubah status (admin/petugas)
    public function update(Request $request, PenukaranReward $penukaran)
    {
        $data = $request->validate(['status' => 'required|in:diambil,batal']);
        $this->prosesStatus($penukaran, $data['status']);

        return back()->with('success', 'Status diperbarui.');
    }

    private function prosesStatus(PenukaranReward $penukaran, string $status): void
    {
        DB::transaction(function () use ($penukaran, $status) {
            $data = PenukaranReward::lockForUpdate()->findOrFail($penukaran->id);

            if ($data->status !== 'diproses') {
                throw ValidationException::withMessages(['status' => 'Penukaran ini sudah selesai atau dibatalkan.']);
            }

            if ($status === 'batal') {
                Nasabah::whereKey($data->nasabah_id)->increment('poin', $data->poin_dipakai);
                Reward::whereKey($data->reward_id)->increment('stok');
            }

            $data->update(['status' => $status]);
        });
    }
}