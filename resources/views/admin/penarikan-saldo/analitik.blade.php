@extends('layouts.admin')
@section('title', 'Analitik Penarikan Saldo')
@section('breadcrumb', 'Penarikan Saldo / Analitik')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/gracia_p11_p12.css') }}?v={{ file_exists(public_path('css/gracia_p11_p12.css')) ? filemtime(public_path('css/gracia_p11_p12.css')) : '1' }}">
@endpush

@section('content')
<div class="page-heading">
    <div>
        <div class="eyebrow">PENARIKAN · ANALITIK</div>
        <h1>Analitik Penarikan Saldo</h1>
        <p>Ringkasan tren pencairan dana, rasio persetujuan, dan distribusi metode pembayaran.</p>
    </div>
    <div class="heading-actions">
        <a class="btn btn-outline" href="{{ route('admin.penarikan-saldo.index') }}">Kembali ke Daftar</a>
        <a class="btn btn-primary" href="{{ route('admin.penarikan-saldo.export-csv') }}"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" x2="12" y1="15" y2="3"/></svg><span>Export CSV</span></a>
    </div>
</div>

<div class="reward-stats-grid">
    <div class="mini-stat reward-stat-card">
        <div class="stat-icon green">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2v20"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
        </div>
        <div>
            <small>DICAIRKAN BULAN INI</small>
            <strong>Rp {{ number_format($totalDicairkanBulanIni, 0, ',', '.') }}</strong>
        </div>
    </div>
    <div class="mini-stat reward-stat-card">
        <div class="stat-icon blue">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="m9 12 2 2 4-4"/></svg>
        </div>
        <div>
            <small>RASIO PERSETUJUAN</small>
            <strong>{{ $rasioPersetujuan }}% <span>dari {{ $totalDiprosesLabel = $totalDisetujui + $totalSelesai + $totalDitolak }} diproses</span></strong>
        </div>
    </div>
    <div class="mini-stat reward-stat-card">
        <div class="stat-icon purple">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
        </div>
        <div>
            <small>RATA-RATA PENCAIRAN</small>
            <strong>Rp {{ number_format($rataRataNominal, 0, ',', '.') }}</strong>
        </div>
    </div>
    <div class="mini-stat reward-stat-card">
        <div class="stat-icon orange">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
        </div>
        <div>
            <small>ANTREAN MENUNGGU</small>
            <strong>{{ $totalDiajukan }} <span>diajukan</span></strong>
        </div>
    </div>
</div>

<div class="analytics-grid">
    <div class="chart-card">
        <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:12px;flex-wrap:wrap;">
            <div>
                <h3>Tren Pencairan {{ $hari }} Hari Terakhir</h3>
                <p>Total nominal penarikan berstatus selesai per hari</p>
            </div>
            <form method="GET" action="{{ route('admin.penarikan-saldo.analitik') }}">
                <select name="hari" class="toolbar-select" onchange="this.form.submit()" aria-label="Rentang hari">
                    <option value="7" @selected($hari === 7)>7 Hari Terakhir</option>
                    <option value="14" @selected($hari === 14)>14 Hari Terakhir</option>
                    <option value="30" @selected($hari === 30)>30 Hari Terakhir</option>
                </select>
            </form>
        </div>
        <div class="chart-box">
            <canvas id="trenPenarikanChart"></canvas>
        </div>
    </div>

    <div class="chart-card">
        <h3>Komposisi Metode</h3>
        <p>Distribusi nominal pencairan selesai per kategori jalur</p>
        <div class="chart-box">
            <canvas id="komposisiMetodeChart"></canvas>
        </div>
    </div>
</div>

<div class="panel">
    <div class="data-toolbar">
        <div>
            <h3>Nasabah dengan Total Pencairan Tertinggi</h3>
            <p>Lima nasabah teratas berdasarkan nominal penarikan berstatus selesai</p>
        </div>
    </div>
    <div class="table-scroll">
        <table class="table-responsive-cards tanpa-sticky">
            <thead>
                <tr>
                    <th>Nasabah</th>
                    <th>NIK</th>
                    <th>Jumlah Transaksi</th>
                    <th class="align-right">Total Dicairkan</th>
                </tr>
            </thead>
            <tbody>
                @forelse($topNasabah as $row)
                    <tr>
                        <td data-label="Nasabah">
                            @if($row->nasabah)
                                <a href="{{ route('admin.penarikan-saldo.nasabah', $row->nasabah) }}" style="color:#0f172a;font-weight:700;text-decoration:none;">
                                    {{ $row->nasabah->nama }}
                                </a>
                            @else
                                -
                            @endif
                        </td>
                        <td data-label="NIK">{{ $row->nasabah?->nik ?: '-' }}</td>
                        <td data-label="Jumlah Transaksi">{{ $row->jumlah_transaksi }} transaksi</td>
                        <td data-label="Total Dicairkan" class="align-right"><strong>Rp {{ number_format((float) $row->total_nominal, 0, ',', '.') }}</strong></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="empty-table">Belum ada transaksi penarikan yang berstatus selesai.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    if (typeof Chart === 'undefined') return;

    const trenCtx = document.getElementById('trenPenarikanChart');
    if (trenCtx) {
        new Chart(trenCtx, {
            type: 'bar',
            data: {
                labels: @json($trenLabels),
                datasets: [{
                    label: 'Nominal Dicairkan (Rp)',
                    data: @json($trenNominal),
                    backgroundColor: 'rgba(28, 160, 152, 0.22)',
                    borderColor: '#1ca098',
                    borderWidth: 2,
                    borderRadius: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    y: { beginAtZero: true }
                }
            }
        });
    }

    const compCtx = document.getElementById('komposisiMetodeChart');
    if (compCtx) {
        new Chart(compCtx, {
            type: 'doughnut',
            data: {
                labels: @json($komposisiLabels),
                datasets: [{
                    data: @json($komposisiNominal),
                    backgroundColor: ['#1ca098', '#2f6fdb', '#7c5cdb'],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'bottom' }
                }
            }
        });
    }
});
</script>
@endpush
