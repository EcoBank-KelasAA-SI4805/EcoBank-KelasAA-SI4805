<?php

namespace App\Http\Controllers;

use App\Models\MetodePenarikan;
use App\Models\Nasabah;
use App\Models\PenarikanSaldo;
use App\Services\PenarikanSaldoService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

/**
 * P-16: CRUD Penarikan Saldo
 * Gracia Gebriella Sianturi – 102022400331
 */
class PenarikanSaldoController extends Controller
{
    // R: Daftar penarikan + filter status, cari & rentang tanggal (Admin & Petugas)
    public function index(Request $request)
    {
        $status        = trim((string) $request->input('status', ''));
        $q             = trim((string) $request->input('q', ''));
        $dariTanggal   = trim((string) $request->input('dari_tanggal', ''));
        $sampaiTanggal = trim((string) $request->input('sampai_tanggal', ''));

        $query = $this->buildAdminQuery($request);
        $query->latest('id');
        $penarikan = $query->paginate(10);
        $penarikan->withQueryString();

        $totalPengajuan = PenarikanSaldo::count();
        $totalDiajukan  = PenarikanSaldo::where('status', 'diajukan')->count();
        $totalDicairkan = (float) PenarikanSaldo::where('status', 'selesai')->sum('jumlah');
        $totalDitolak   = PenarikanSaldo::where('status', 'ditolak')->count();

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

    public function exportCsv(Request $request)
    {
        $rows     = $this->buildAdminQuery($request)->latest('id')->get();
        $filename = 'rekap-penarikan-saldo-' . now()->format('Ymd-His') . '.csv';

        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'w');
            // UTF-8 BOM agar Excel Windows membaca karakter Indonesia dengan benar
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['ID', 'Tanggal Pengajuan', 'Nama Nasabah', 'NIK', 'Metode Penarikan', 'Nominal (Rp)', 'Status', 'Catatan']);

            foreach ($rows as $row) {
                fputcsv($out, [
                    $row->id,
                    $row->created_at?->format('Y-m-d H:i'),
                    $row->nasabah?->nama ?? '-',
                    $row->nasabah?->nik ?? '-',
                    $row->metodePenarikan?->nama_metode ?? '-',
                    (int) $row->jumlah,
                    $row->statusLabel(),
                    $row->catatan ?: '-',
                ]);
            }

            fclose($out);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function cetakStruk(PenarikanSaldo $penarikanSaldo)
    {
        $penarikanSaldo->load(['nasabah', 'metodePenarikan']);

        return view('penarikan-saldo.struk', [
            'penarikanSaldo' => $penarikanSaldo,
            'backUrl'        => route('admin.penarikan-saldo.show', $penarikanSaldo),
        ]);
    }

    // C: Form ajukan penarikan (Admin & Petugas)
    public function create()
    {
        $nasabahList = Nasabah::where('role', 'Nasabah')->orderBy('nama')->get();
        $metodeList  = MetodePenarikan::where('status_aktif', true)->orderBy('nama_metode')->get();

        return view('admin.penarikan-saldo.form', [
            'isEdit'      => false,
            'penarikan'   => new PenarikanSaldo(),
            'nasabahList' => $nasabahList,
            'metodeList'  => $metodeList,
        ]);
    }

    // C: Simpan pengajuan baru (Admin & Petugas)
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nasabah_id'          => 'required|exists:nasabah,id',
            'metode_penarikan_id' => 'required|exists:metode_penarikans,id',
            'jumlah'              => 'required|numeric|min:1',
            'catatan'             => 'nullable|string|max:500',
        ]);

        $nasabah = Nasabah::findOrFail($validated['nasabah_id']);
        $error   = $this->processWithdrawalRequest($nasabah, $validated);

        if ($error !== null) {
            return back()->withInput()->withErrors(['jumlah' => $error]);
        }

        return redirect()->route('admin.penarikan-saldo.index')
            ->with('success', 'Pengajuan penarikan berhasil dibuat.');
    }

    // R: Detail penarikan (Admin & Petugas)
    public function show(PenarikanSaldo $penarikanSaldo)
    {
        $penarikanSaldo->load(['nasabah', 'metodePenarikan']);
        return view('admin.penarikan-saldo.show', compact('penarikanSaldo'));
    }

    public function edit(PenarikanSaldo $penarikanSaldo)
    {
        $penarikanSaldo->load(['nasabah', 'metodePenarikan']);
        $canEditDetail = $penarikanSaldo->bisaDiedit();
        $metodeList    = MetodePenarikan::where('status_aktif', true)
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

        $service = app(PenarikanSaldoService::class);
        $result  = $service->perbaruiPengajuan($penarikanSaldo, $validated, Auth::id());

        if ($result['error'] !== null) {
            if ($result['field'] === 'status') {
                return back()->withInput()->with('error', $result['error']);
            }

            return back()->withInput()->withErrors([$result['field'] => $result['error']]);
        }

        return redirect()->route('admin.penarikan-saldo.show', $penarikanSaldo)
            ->with('success', 'Pengajuan penarikan berhasil diperbarui.');
    }

    // D: Batalkan pengajuan (hanya jika status = diajukan)
    public function destroy(PenarikanSaldo $penarikanSaldo)
    {
        if (!$penarikanSaldo->bisaDibatalkan()) {
            return back()->with('error', 'Hanya pengajuan dengan status "Diajukan" yang dapat dibatalkan.');
        }

        $penarikanSaldo->delete();

        return redirect()->route('admin.penarikan-saldo.index')
            ->with('success', 'Pengajuan penarikan berhasil dibatalkan.');
    }

    // =========================================================================
    // SISI NASABAH (Daftar, Ajukan, Detail, Batalkan Pengajuan Milik Sendiri)
    // =========================================================================

    public function nasabahIndex(Request $request)
    {
        $nasabah = Auth::user();
        $status  = trim((string) $request->input('status', ''));

        $query = PenarikanSaldo::with('metodePenarikan')
            ->where('nasabah_id', $nasabah->id)
            ->when($status, fn($query) => $query->where('status', $status));
        $query->latest('id');
        $penarikan = $query->paginate(10);
        $penarikan->withQueryString();

        $totalMenunggu  = PenarikanSaldo::where('nasabah_id', $nasabah->id)->where('status', 'diajukan')->count();
        $totalDicairkan = (float) PenarikanSaldo::where('nasabah_id', $nasabah->id)->where('status', 'selesai')->sum('jumlah');

        return view('penarikan-saldo.index', compact(
            'nasabah',
            'penarikan',
            'status',
            'totalMenunggu',
            'totalDicairkan'
        ));
    }

    public function nasabahCreate()
    {
        $nasabah    = Auth::user();
        $metodeList = MetodePenarikan::where('status_aktif', true)->orderBy('minimal_tarik')->get();

        return view('penarikan-saldo.form', compact('nasabah', 'metodeList'));
    }

    public function nasabahStore(Request $request)
    {
        $nasabah   = Auth::user();
        $validated = $request->validate([
            'metode_penarikan_id' => 'required|exists:metode_penarikans,id',
            'jumlah'              => 'required|numeric|min:1',
            'catatan'             => 'nullable|string|max:500',
        ], [
            'metode_penarikan_id.required' => 'Metode penarikan wajib dipilih.',
            'jumlah.required'              => 'Nominal penarikan wajib diisi.',
            'jumlah.numeric'               => 'Nominal penarikan harus berupa angka.',
            'jumlah.min'                   => 'Nominal penarikan minimal Rp 1.',
        ]);

        $error = $this->processWithdrawalRequest($nasabah, $validated);

        if ($error !== null) {
            return back()->withInput()->withErrors(['jumlah' => $error]);
        }

        return redirect()->route('penarikan-saldo.public')
            ->with('success', 'Pengajuan penarikan saldo berhasil dikirim dan menunggu verifikasi petugas.');
    }

    public function nasabahShow(PenarikanSaldo $penarikanSaldo)
    {
        abort_if($penarikanSaldo->nasabah_id !== Auth::id(), 403, 'Anda tidak berhak melihat pengajuan milik nasabah lain.');

        $penarikanSaldo->load('metodePenarikan');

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

    public function nasabahDestroy(PenarikanSaldo $penarikanSaldo)
    {
        abort_if($penarikanSaldo->nasabah_id !== Auth::id(), 403, 'Anda tidak berhak membatalkan pengajuan milik nasabah lain.');

        if (!$penarikanSaldo->bisaDibatalkan()) {
            return back()->with('error', 'Hanya pengajuan dengan status "Diajukan" yang dapat dibatalkan.');
        }

        $penarikanSaldo->delete();

        return redirect()->route('penarikan-saldo.public')
            ->with('success', 'Pengajuan penarikan saldo berhasil dibatalkan.');
    }

    private function processWithdrawalRequest(Nasabah $nasabah, array $data): ?string
    {
        $metode = MetodePenarikan::findOrFail($data['metode_penarikan_id']);

        if (!$metode->status_aktif) {
            return 'Metode penarikan yang dipilih sedang nonaktif.';
        }

        if ($nasabah->saldo < $data['jumlah']) {
            return 'Saldo nasabah tidak mencukupi (saldo: Rp ' . number_format($nasabah->saldo, 0, ',', '.') . ').';
        }

        if ($data['jumlah'] < $metode->minimal_tarik) {
            return 'Jumlah penarikan kurang dari minimal Rp ' . number_format($metode->minimal_tarik, 0, ',', '.') . '.';
        }

        PenarikanSaldo::create([
            'nasabah_id'          => $nasabah->id,
            'metode_penarikan_id' => $metode->id,
            'jumlah'              => $data['jumlah'],
            'catatan'             => isset($data['catatan']) ? trim($data['catatan']) : null,
            'status'              => 'diajukan',
        ]);

        return null;
    }

    private function buildAdminQuery(Request $request)
    {
        $status        = $request->string('status')->trim()->toString();
        $q             = $request->string('q')->trim()->toString();
        $dariTanggal   = $request->string('dari_tanggal')->trim()->toString();
        $sampaiTanggal = $request->string('sampai_tanggal')->trim()->toString();

        return PenarikanSaldo::with(['nasabah', 'metodePenarikan'])
            ->when($status, fn($query) => $query->where('status', $status))
            ->when($q, fn($query) => $query->whereHas('nasabah', fn($q2) =>
                $q2->where(fn($sub) => $sub->where('nama', 'like', "%{$q}%")->orWhere('nik', 'like', "%{$q}%"))
            ))
            ->when($dariTanggal, fn($query) => $query->whereDate('created_at', '>=', $dariTanggal))
            ->when($sampaiTanggal, fn($query) => $query->whereDate('created_at', '<=', $sampaiTanggal));
    }
}
