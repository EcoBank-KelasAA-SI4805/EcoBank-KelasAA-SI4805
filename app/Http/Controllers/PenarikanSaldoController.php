<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ExportsCsv;
use App\Http\Requests\PenarikanSaldoRequest;
use App\Models\MetodePenarikan;
use App\Models\Nasabah;
use App\Models\PenarikanSaldo;
use App\Models\PenarikanSaldoLog;
use App\Services\PenarikanSaldoService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PenarikanSaldoController extends Controller
{
    use ExportsCsv;

    public function __construct(
        private readonly PenarikanSaldoService $service
    ) {}

    public function index(Request $request)
    {
        $status = $request->string('status')->trim()->toString();
        $q = $request->string('q')->trim()->toString();
        $dariTanggal = $request->string('dari_tanggal')->trim()->toString();
        $sampaiTanggal = $request->string('sampai_tanggal')->trim()->toString();

        $penarikan = $this->buildAdminQuery($request)
            ->latest('id')
            ->paginate(10);
        $penarikan->withQueryString();

        $totalPengajuan = PenarikanSaldo::count();
        $totalDiajukan = PenarikanSaldo::where('status', 'diajukan')->count();
        $totalDicairkan = (float) PenarikanSaldo::where('status', 'selesai')->sum('jumlah');
        $totalDitolak = PenarikanSaldo::where('status', 'ditolak')->count();

        return view('admin.penarikan-saldo.index', compact(
            'penarikan',
            'status',
            'q',
            'dariTanggal',
            'sampaiTanggal',
            'totalPengajuan',
            'totalDiajukan',
            'totalDicairkan',
            'totalDitolak'
        ));
    }

    public function analitik(Request $request)
    {
        $hari = (int) $request->input('hari', 7);
        $data = $this->service->ringkasanAnalitik($hari);

        return view('admin.penarikan-saldo.analitik', $data);
    }

    public function exportCsv(Request $request)
    {
        $rows = $this->buildAdminQuery($request)->latest('id')->get();

        return $this->streamCsvDownload(
            'rekap-penarikan-saldo',
            ['ID', 'Tanggal Pengajuan', 'Nama Nasabah', 'NIK', 'Metode Penarikan', 'Nominal (Rp)', 'Status', 'Catatan'],
            $rows
        );
    }

    public function cetakLaporan(Request $request)
    {
        $status = $request->string('status')->trim()->toString();
        $q = $request->string('q')->trim()->toString();
        $dariTanggal = $request->string('dari_tanggal')->trim()->toString();
        $sampaiTanggal = $request->string('sampai_tanggal')->trim()->toString();

        $items = $this->buildAdminQuery($request)->latest('id')->get();
        $totalNominal = (float) $items->sum('jumlah');
        $totalSelesai = (float) $items->where('status', 'selesai')->sum('jumlah');

        return view('admin.penarikan-saldo.cetak', compact(
            'items',
            'status',
            'q',
            'dariTanggal',
            'sampaiTanggal',
            'totalNominal',
            'totalSelesai'
        ));
    }

    public function bulkAction(Request $request)
    {
        $validated = $request->validate([
            'ids'     => ['required', 'array', 'min:1'],
            'ids.*'   => ['integer', 'exists:penarikan_saldo,id'],
            'aksi'    => ['required', 'in:disetujui,ditolak'],
            'catatan' => ['nullable', 'string', 'max:500'],
        ], [
            'ids.required' => 'Pilih minimal satu pengajuan terlebih dahulu.',
            'ids.min'      => 'Pilih minimal satu pengajuan terlebih dahulu.',
            'aksi.in'      => 'Aksi massal tidak valid.',
        ]);

        $count = $this->service->prosesBulk(
            $validated['ids'],
            $validated['aksi'],
            $validated['catatan'] ?? null,
            Auth::id()
        );

        if ($count === 0) {
            return back()->with('error', 'Tidak ada pengajuan berstatus Diajukan yang dapat diproses.');
        }

        $label = $validated['aksi'] === 'disetujui' ? 'disetujui' : 'ditolak';

        return back()->with('success', "{$count} pengajuan penarikan berhasil {$label}.");
    }

    public function cetakStruk(PenarikanSaldo $penarikanSaldo)
    {
        $penarikanSaldo->load(['nasabah', 'metodePenarikan']);

        return view('penarikan-saldo.struk', [
            'penarikanSaldo' => $penarikanSaldo,
            'backUrl'        => route('admin.penarikan-saldo.show', $penarikanSaldo),
        ]);
    }

    public function riwayatNasabah(Nasabah $nasabah)
    {
        $riwayat = PenarikanSaldo::with('metodePenarikan')
            ->where('nasabah_id', $nasabah->id)
            ->latest('id')
            ->paginate(10);

        $totalDicairkan = (float) PenarikanSaldo::where('nasabah_id', $nasabah->id)
            ->where('status', 'selesai')
            ->sum('jumlah');
        $totalDiajukan = PenarikanSaldo::where('nasabah_id', $nasabah->id)
            ->where('status', 'diajukan')
            ->count();

        return view('admin.penarikan-saldo.riwayat-nasabah', compact(
            'nasabah',
            'riwayat',
            'totalDicairkan',
            'totalDiajukan'
        ));
    }

    public function logAktivitas(Request $request)
    {
        $status = $request->string('status')->trim()->toString();
        $q = $request->string('q')->trim()->toString();
        $dariTanggal = $request->string('dari_tanggal')->trim()->toString();
        $sampaiTanggal = $request->string('sampai_tanggal')->trim()->toString();

        $logs = PenarikanSaldoLog::with(['penarikanSaldo.nasabah', 'penarikanSaldo.metodePenarikan', 'diubahOleh'])
            ->filterStatusBaru($status)
            ->cari($q)
            ->filterTanggal($dariTanggal, $sampaiTanggal)
            ->latest('id')
            ->paginate(15);
        $logs->withQueryString();

        $totalLog = PenarikanSaldoLog::count();
        $totalDisetujui = PenarikanSaldoLog::where('status_baru', 'disetujui')->count();
        $totalSelesai = PenarikanSaldoLog::where('status_baru', 'selesai')->count();
        $totalDitolak = PenarikanSaldoLog::where('status_baru', 'ditolak')->count();

        return view('admin.penarikan-saldo.logs', compact(
            'logs',
            'status',
            'q',
            'dariTanggal',
            'sampaiTanggal',
            'totalLog',
            'totalDisetujui',
            'totalSelesai',
            'totalDitolak'
        ));
    }

    public function exportLogCsv(Request $request)
    {
        $status = $request->string('status')->trim()->toString();
        $q = $request->string('q')->trim()->toString();
        $dariTanggal = $request->string('dari_tanggal')->trim()->toString();
        $sampaiTanggal = $request->string('sampai_tanggal')->trim()->toString();

        $rows = PenarikanSaldoLog::with(['penarikanSaldo.nasabah', 'diubahOleh'])
            ->filterStatusBaru($status)
            ->cari($q)
            ->filterTanggal($dariTanggal, $sampaiTanggal)
            ->latest('id')
            ->get();

        return $this->streamCsvDownload(
            'audit-log-penarikan-saldo',
            ['No', 'Waktu', 'ID Pengajuan', 'Nasabah', 'Status Lama', 'Status Baru', 'Diubah Oleh', 'Catatan'],
            $rows
        );
    }

    public function create()
    {
        $nasabahList = Nasabah::where('role', 'Nasabah')->orderBy('nama')->get();
        $metodeList = MetodePenarikan::where('status_aktif', true)->orderBy('nama_metode')->get();

        return view('admin.penarikan-saldo.form', [
            'isEdit'      => false,
            'penarikan'   => new PenarikanSaldo(),
            'nasabahList' => $nasabahList,
            'metodeList'  => $metodeList,
        ]);
    }

    public function store(PenarikanSaldoRequest $request)
    {
        $validated = $request->validated();
        $nasabah = Nasabah::findOrFail($validated['nasabah_id']);
        $result = $this->service->ajukan($nasabah, $validated, Auth::id());

        if ($result['error'] !== null) {
            return back()->withInput()->withErrors(['jumlah' => $result['error']]);
        }

        return redirect()->route('admin.penarikan-saldo.index')
            ->with('success', 'Pengajuan penarikan berhasil dibuat.');
    }

    public function show(PenarikanSaldo $penarikanSaldo)
    {
        $penarikanSaldo->load(['nasabah', 'metodePenarikan', 'logs.diubahOleh']);

        return view('admin.penarikan-saldo.show', compact('penarikanSaldo'));
    }

    public function edit(PenarikanSaldo $penarikanSaldo)
    {
        $penarikanSaldo->load(['nasabah', 'metodePenarikan']);
        $canEditDetail = $penarikanSaldo->bisaDiedit();
        $metodeList = MetodePenarikan::where('status_aktif', true)
            ->orWhere('id', $penarikanSaldo->metode_penarikan_id)
            ->orderBy('nama_metode')
            ->get();

        return view('admin.penarikan-saldo.update-status', compact('penarikanSaldo', 'metodeList', 'canEditDetail'));
    }

    public function update(Request $request, PenarikanSaldo $penarikanSaldo)
    {
        $validated = $request->validate([
            'metode_penarikan_id' => 'sometimes|required|exists:metode_penarikans,id',
            'jumlah'              => 'sometimes|required|numeric|min:1',
            'status'              => 'required|in:diajukan,disetujui,ditolak,selesai',
            'catatan'             => 'nullable|string|max:500',
        ], [
            'metode_penarikan_id.exists' => 'Metode penarikan tidak valid.',
            'jumlah.numeric'             => 'Nominal penarikan harus berupa angka.',
            'jumlah.min'                 => 'Nominal penarikan minimal Rp 1.',
        ]);

        $result = $this->service->perbaruiPengajuan($penarikanSaldo, $validated, Auth::id());

        if ($result['error'] !== null) {
            if ($result['field'] === 'status') {
                return back()->withInput()->with('error', $result['error']);
            }

            return back()->withInput()->withErrors([$result['field'] => $result['error']]);
        }

        return redirect()->route('admin.penarikan-saldo.show', $penarikanSaldo)
            ->with('success', 'Pengajuan penarikan berhasil diperbarui.');
    }

    public function setujui(PenarikanSaldo $penarikanSaldo)
    {
        if ($penarikanSaldo->status !== 'diajukan') {
            return back()->with('error', 'Hanya pengajuan berstatus "Diajukan" yang dapat disetujui.');
        }

        $this->service->ubahStatus($penarikanSaldo, 'disetujui', $penarikanSaldo->catatan, Auth::id());

        return back()->with('success', 'Pengajuan penarikan #' . $penarikanSaldo->id . ' berhasil disetujui.');
    }

    public function selesaikan(PenarikanSaldo $penarikanSaldo)
    {
        if (!$penarikanSaldo->bisaDiedit()) {
            return back()->with('error', 'Penarikan ini tidak dapat diselesaikan dari status saat ini.');
        }

        if (!$this->service->ubahStatus($penarikanSaldo, 'selesai', $penarikanSaldo->catatan, Auth::id())) {
            return back()->with('error', 'Saldo nasabah tidak mencukupi untuk menyelesaikan penarikan ini.');
        }

        return back()->with('success', 'Penarikan #' . $penarikanSaldo->id . ' selesai dan saldo nasabah telah dipotong.');
    }

    public function destroy(PenarikanSaldo $penarikanSaldo)
    {
        if (!$this->service->batalkan($penarikanSaldo)) {
            return back()->with('error', 'Hanya pengajuan dengan status "Diajukan" yang dapat dibatalkan.');
        }

        return redirect()->route('admin.penarikan-saldo.index')
            ->with('success', 'Pengajuan penarikan berhasil dibatalkan.');
    }

    public function nasabahIndex(Request $request)
    {
        $nasabah = Auth::user();
        $status = $request->string('status')->trim()->toString();
        $dariTanggal = $request->string('dari_tanggal')->trim()->toString();
        $sampaiTanggal = $request->string('sampai_tanggal')->trim()->toString();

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

        return view('penarikan-saldo.form', compact('nasabah', 'metodeList'));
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
        $status = $request->string('status')->trim()->toString();
        $dariTanggal = $request->string('dari_tanggal')->trim()->toString();
        $sampaiTanggal = $request->string('sampai_tanggal')->trim()->toString();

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

    private function buildAdminQuery(Request $request)
    {
        $status = $request->string('status')->trim()->toString();
        $q = $request->string('q')->trim()->toString();
        $dariTanggal = $request->string('dari_tanggal')->trim()->toString();
        $sampaiTanggal = $request->string('sampai_tanggal')->trim()->toString();

        return PenarikanSaldo::with(['nasabah', 'metodePenarikan'])
            ->filterStatus($status)
            ->cari($q)
            ->filterTanggal($dariTanggal, $sampaiTanggal);
    }
}