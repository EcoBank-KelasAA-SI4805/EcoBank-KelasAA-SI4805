<?php

namespace App\Services;

use App\Models\PenarikanSaldo;
use Illuminate\Support\Carbon;

/**
 * Ringkasan analitik penarikan saldo (dipisah dari PenarikanSaldoService
 * supaya service transaksi tetap fokus pada alur pengajuan & status).
 */
class PenarikanSaldoAnalitik
{
    public function ringkasan(int $hari = 7): array
    {
        $hari = in_array($hari, [7, 14, 30], true) ? $hari : 7;

        $totalPengajuan = PenarikanSaldo::count();
        $totalDiajukan  = PenarikanSaldo::where('status', 'diajukan')->count();
        $totalDisetujui = PenarikanSaldo::where('status', 'disetujui')->count();
        $totalDitolak   = PenarikanSaldo::where('status', 'ditolak')->count();
        $totalSelesai   = PenarikanSaldo::where('status', 'selesai')->count();

        $totalDiproses    = $totalDisetujui + $totalSelesai + $totalDitolak;
        $rasioPersetujuan = $totalDiproses > 0
            ? round((($totalDisetujui + $totalSelesai) / $totalDiproses) * 100, 1)
            : 0.0;

        $rataRataNominal = (float) (PenarikanSaldo::where('status', 'selesai')->avg('jumlah') ?? 0);
        $totalDicairkanBulanIni = (float) PenarikanSaldo::where('status', 'selesai')
            ->whereBetween('updated_at', [now()->startOfMonth(), now()->endOfMonth()])
            ->sum('jumlah');

        [$trenLabels, $trenNominal] = $this->trenHarian($hari);
        [$komposisiLabels, $komposisiNominal, $komposisiJumlah] = $this->komposisiKategori();

        $topNasabah = PenarikanSaldo::selectRaw('nasabah_id, COUNT(*) as jumlah_transaksi, SUM(jumlah) as total_nominal')
            ->with('nasabah')
            ->where('status', 'selesai')
            ->groupBy('nasabah_id')
            ->orderByDesc('total_nominal')
            ->limit(5)
            ->get();

        return [
            'hari'                   => $hari,
            'totalPengajuan'         => $totalPengajuan,
            'totalDiajukan'          => $totalDiajukan,
            'totalDisetujui'         => $totalDisetujui,
            'totalDitolak'           => $totalDitolak,
            'totalSelesai'           => $totalSelesai,
            'rasioPersetujuan'       => $rasioPersetujuan,
            'rataRataNominal'        => $rataRataNominal,
            'totalDicairkanBulanIni' => $totalDicairkanBulanIni,
            'trenLabels'             => $trenLabels,
            'trenNominal'            => $trenNominal,
            'komposisiLabels'        => $komposisiLabels,
            'komposisiNominal'       => $komposisiNominal,
            'komposisiJumlah'        => $komposisiJumlah,
            'topNasabah'             => $topNasabah,
        ];
    }

    private function trenHarian(int $hari): array
    {
        $start = now()->subDays($hari - 1)->startOfDay();
        $selesaiRows = PenarikanSaldo::where('status', 'selesai')
            ->where('updated_at', '>=', $start)
            ->get(['jumlah', 'updated_at']);

        $byDate = [];
        foreach ($selesaiRows as $row) {
            $key = Carbon::parse($row->updated_at)->format('Y-m-d');
            $byDate[$key] = ($byDate[$key] ?? 0) + (float) $row->jumlah;
        }

        $labels = [];
        $nominal = [];
        for ($i = $hari - 1; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $labels[] = $date->format('d M');
            $nominal[] = (float) ($byDate[$date->format('Y-m-d')] ?? 0);
        }

        return [$labels, $nominal];
    }

    private function komposisiKategori(): array
    {
        $labels = [
            'tunai'    => 'Kasir Tunai',
            'transfer' => 'Transfer Bank',
            'ewallet'  => 'E-Wallet',
        ];
        $totals = ['tunai' => 0.0, 'transfer' => 0.0, 'ewallet' => 0.0];
        $counts = ['tunai' => 0, 'transfer' => 0, 'ewallet' => 0];

        $metodeRows = PenarikanSaldo::with('metodePenarikan')
            ->where('status', 'selesai')
            ->get();

        foreach ($metodeRows as $row) {
            $kat = $row->metodePenarikan?->kategori ?? 'tunai';
            if (!isset($totals[$kat])) {
                $kat = 'tunai';
            }
            $totals[$kat] += (float) $row->jumlah;
            $counts[$kat]++;
        }

        return [array_values($labels), array_values($totals), array_values($counts)];
    }
}
