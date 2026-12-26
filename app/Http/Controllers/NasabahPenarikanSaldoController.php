<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ReadsFilters;
use App\Http\Requests\PenarikanSaldoRequest;
use App\Models\MetodePenarikan;
use App\Models\PenarikanSaldo;
use App\Services\PenarikanSaldoService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NasabahPenarikanSaldoController extends Controller
{
    use ReadsFilters;

    public function __construct(
        private readonly PenarikanSaldoService $service
    ) {}

    public function nasabahIndex(Request $request)
    {
        $nasabah = Auth::user();
        [$status, $dariTanggal, $sampaiTanggal] = $this->filterTeks($request, 'status', 'dari_tanggal', 'sampai_tanggal');

        $penarikan = PenarikanSaldo::with('metodePenarikan')
            ->where('nasabah_id', $nasabah->id)
            ->filterStatus($status)
            ->filterTanggal($dariTanggal, $sampaiTanggal)
            ->latest('id')
            ->paginate(10);
        $penarikan->withQueryString();

        $totalMenunggu = PenarikanSaldo::where('nasabah_id', $nasabah->id)->where('status', 'diajukan')->count();
        $totalDicairkan = (float) PenarikanSaldo::where('nasabah_id', $nasabah->id)->where('status', 'selesai')->sum('jumlah');

        return view('penarikan-saldo.index', compact(
            'nasabah',
            'penarikan',
            'status',
            'dariTanggal',
            'sampaiTanggal',
            'totalMenunggu',
            'totalDicairkan'
        ));
    }

    public function nasabahCreate()
    {
        $nasabah = Auth::user();
        $metodeList = MetodePenarikan::where('status_aktif', true)->orderBy('minimal_tarik')->get();

        $saldoTersedia = $this->service->saldoTersedia($nasabah);

        return view('penarikan-saldo.form', compact('nasabah', 'metodeList', 'saldoTersedia'));
    }

    public function nasabahStore(PenarikanSaldoRequest $request)
    {
        $nasabah = Auth::user();
        $result = $this->service->ajukan($nasabah, $request->validated(), $nasabah->id);

        if ($result['error'] !== null) {
            return back()->withInput()->withErrors(['jumlah' => $result['error']]);
        }

        return redirect()->route('penarikan-saldo.public')
            ->with('success', 'Pengajuan penarikan saldo berhasil dikirim dan menunggu verifikasi petugas.');
    }

    public function nasabahShow(PenarikanSaldo $penarikanSaldo)
    {
        abort_if($penarikanSaldo->nasabah_id !== Auth::id(), 403, 'Anda tidak berhak melihat pengajuan milik nasabah lain.');

        $penarikanSaldo->load(['metodePenarikan', 'logs.diubahOleh']);

        return view('penarikan-saldo.show', [
            'nasabah'        => Auth::user(),
            'penarikanSaldo' => $penarikanSaldo,
        ]);
    }

    public function nasabahCetakStruk(PenarikanSaldo $penarikanSaldo)
    {
        abort_if($penarikanSaldo->nasabah_id !== Auth::id(), 403, 'Anda tidak berhak mencetak struk milik nasabah lain.');

        $penarikanSaldo->load(['nasabah', 'metodePenarikan']);

        return view('penarikan-saldo.struk', [
            'penarikanSaldo' => $penarikanSaldo,
            'backUrl'        => route('penarikan-saldo.public.show', $penarikanSaldo),
        ]);
    }

    public function nasabahCetakRiwayat(Request $request)
    {
        $nasabah = Auth::user();
        [$status, $dariTanggal, $sampaiTanggal] = $this->filterTeks($request, 'status', 'dari_tanggal', 'sampai_tanggal');

        $items = PenarikanSaldo::with('metodePenarikan')
            ->where('nasabah_id', $nasabah->id)
            ->filterStatus($status)
            ->filterTanggal($dariTanggal, $sampaiTanggal)
            ->latest('id')
            ->get();

        $totalDicairkan = (float) $items->where('status', 'selesai')->sum('jumlah');

        return view('penarikan-saldo.cetak-riwayat', compact(
            'nasabah',
            'items',
            'status',
            'dariTanggal',
            'sampaiTanggal',
            'totalDicairkan'
        ));
    }

    public function nasabahDestroy(PenarikanSaldo $penarikanSaldo)
    {
        abort_if($penarikanSaldo->nasabah_id !== Auth::id(), 403, 'Anda tidak berhak membatalkan pengajuan milik nasabah lain.');

        if (!$this->service->batalkan($penarikanSaldo)) {
            return back()->with('error', 'Hanya pengajuan dengan status "Diajukan" yang dapat dibatalkan.');
        }

        return redirect()->route('penarikan-saldo.public')
            ->with('success', 'Pengajuan penarikan saldo berhasil dibatalkan.');
    }
}
