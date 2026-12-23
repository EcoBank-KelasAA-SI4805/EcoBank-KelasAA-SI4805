<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ExportsCsv;
use App\Http\Controllers\Concerns\ReadsFilters;
use App\Models\Nasabah;
use App\Models\PenarikanSaldoLog;
use Illuminate\Http\Request;

class PenarikanSaldoLogController extends Controller
{
    use ExportsCsv;
    use ReadsFilters;

    public function logAktivitas(Request $request)
    {
        [$status, $q, $dariTanggal, $sampaiTanggal] = $this->filterLog($request);

        $logs = $this->queryLog([$status, $q, $dariTanggal, $sampaiTanggal], ['penarikanSaldo.nasabah', 'penarikanSaldo.metodePenarikan', 'diubahOleh'])->paginate(15);
        $logs->withQueryString();

        return view('admin.penarikan-saldo.logs', compact('logs', 'status', 'q', 'dariTanggal', 'sampaiTanggal') + $this->ringkasanLog());
    }

    public function exportLogCsv(Request $request)
    {
        $rows = $this->queryLog($this->filterLog($request), ['penarikanSaldo.nasabah', 'diubahOleh'])->get();

        return $this->streamCsvDownload(
            'audit-log-penarikan-saldo',
            ['No', 'Waktu', 'ID Pengajuan', 'Nasabah', 'Status Lama', 'Status Baru', 'Diubah Oleh', 'Catatan'],
            $rows
        );
    }

    private function ringkasanLog(): array
    {
        return [
            'totalLog'       => PenarikanSaldoLog::count(),
            'totalDisetujui' => PenarikanSaldoLog::where('status_baru', 'disetujui')->count(),
            'totalSelesai'   => PenarikanSaldoLog::where('status_baru', 'selesai')->count(),
            'totalDitolak'   => PenarikanSaldoLog::where('status_baru', 'ditolak')->count(),
        ];
    }

    private function filterLog(Request $request): array
    {
        return $this->filterTeks($request, 'status', 'q', 'dari_tanggal', 'sampai_tanggal');
    }

    private function queryLog(array $filter, array $relasi)
    {
        [$status, $q, $dariTanggal, $sampaiTanggal] = $filter;

        return PenarikanSaldoLog::with($relasi)
            ->filterStatusBaru($status)
            ->cari($q)
            ->filterTanggal($dariTanggal, $sampaiTanggal)
            ->latest('id');
    }
}
