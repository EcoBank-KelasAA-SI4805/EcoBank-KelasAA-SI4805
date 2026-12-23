@extends('layouts.admin')
@section('title', 'Audit Log Penarikan Saldo')
@section('breadcrumb', 'Penarikan Saldo / Audit Log')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/gracia_p11_p12.css') }}?v={{ file_exists(public_path('css/gracia_p11_p12.css')) ? filemtime(public_path('css/gracia_p11_p12.css')) : '1' }}">
@endpush

@section('content')
<div class="page-heading">
    <div>
        <div class="eyebrow">PENARIKAN · AUDIT LOG</div>
        <h1>Audit Log Penarikan Saldo</h1>
        <p>Jejak seluruh perubahan status, verifikasi, dan revisi pengajuan penarikan nasabah.</p>
    </div>
    <div class="heading-actions">
        <a class="btn btn-outline" href="{{ route('admin.penarikan-saldo.index') }}">← Kembali ke Daftar</a>
        <a class="btn btn-primary" href="{{ route('admin.penarikan-saldo.logs.export-csv', request()->query()) }}"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" x2="12" y1="15" y2="3"/></svg><span>Export CSV Log</span></a>
    </div>
</div>

<div class="reward-stats-grid">
    <div class="mini-stat reward-stat-card">
        <div class="stat-icon blue">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
        </div>
        <div>
            <small>TOTAL AKTIVITAS LOG</small>
            <strong>{{ $totalLog }} <span>riwayat</span></strong>
        </div>
    </div>
    <div class="mini-stat reward-stat-card">
        <div class="stat-icon orange">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
        </div>
        <div>
            <small>LOG DISETUJUI</small>
            <strong>{{ $totalDisetujui }} <span>kali</span></strong>
        </div>
    </div>
    <div class="mini-stat reward-stat-card">
        <div class="stat-icon green">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="m9 12 2 2 4-4"/></svg>
        </div>
        <div>
            <small>LOG SELESAI</small>
            <strong>{{ $totalSelesai }} <span>kali</span></strong>
        </div>
    </div>
    <div class="mini-stat reward-stat-card">
        <div class="stat-icon purple">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
        </div>
        <div>
            <small>LOG DITOLAK</small>
            <strong>{{ $totalDitolak }} <span>kali</span></strong>
        </div>
    </div>
</div>

<div class="panel">
    <div class="data-toolbar">
        <div>
            <h3>Riwayat Aktivitas Terkini</h3>
            <p>{{ $logs->total() }} entri log ditemukan</p>
        </div>
        <form class="toolbar-actions" method="GET" action="{{ route('admin.penarikan-saldo.logs') }}">
            <input class="data-search" type="search" name="q" value="{{ $q }}" placeholder="Cari nama nasabah, admin, catatan...">
            <select name="status" class="toolbar-select" aria-label="Filter status log">
                <option value="">Semua Status Baru</option>
                <option value="diajukan" @selected($status === 'diajukan')>Diajukan</option>
                <option value="disetujui" @selected($status === 'disetujui')>Disetujui</option>
                <option value="ditolak" @selected($status === 'ditolak')>Ditolak</option>
                <option value="selesai" @selected($status === 'selesai')>Selesai</option>
            </select>
            <input type="date" name="dari_tanggal" value="{{ $dariTanggal }}" class="toolbar-select" aria-label="Dari tanggal">
            <input type="date" name="sampai_tanggal" value="{{ $sampaiTanggal }}" class="toolbar-select" aria-label="Sampai tanggal">
            <button class="btn btn-outline" type="submit">Filter</button>
            @if($q || $status || $dariTanggal || $sampaiTanggal)
                <a class="btn btn-outline" href="{{ route('admin.penarikan-saldo.logs') }}">Reset</a>
            @endif
        </form>
    </div>

    <div class="table-scroll">
        <table class="table-responsive-cards tanpa-sticky tabel-log">
            <thead>
                <tr>
                    <th>WAKTU</th>
                    <th>PENGAJUAN</th>
                    <th>NASABAH</th>
                    <th>PERUBAHAN STATUS</th>
                    <th>DIUBAH OLEH</th>
                    <th>CATATAN</th>
                </tr>
            </thead>
            <tbody>
                @forelse($logs as $log)
                    <tr>
                        <td data-label="Waktu" style="font-size:12px;color:#475569;">{{ $log->created_at?->format('d M Y, H:i') }} WIB</td>
                        <td data-label="Pengajuan">
                            @if($log->penarikanSaldo)
                                <a href="{{ route('admin.penarikan-saldo.show', $log->penarikanSaldo) }}" style="color:var(--green-dark);font-weight:700;text-decoration:none;">
                                    #{{ $log->penarikan_saldo_id }}
                                </a>
                                <div class="table-subtext">Rp {{ number_format((float) $log->penarikanSaldo->jumlah, 0, ',', '.') }}</div>
                            @else
                                #{{ $log->penarikan_saldo_id }}
                            @endif
                        </td>
                        <td data-label="Nasabah">
                            <strong>{{ $log->penarikanSaldo?->nasabah?->nama ?? '-' }}</strong>
                            <div class="table-subtext">{{ $log->penarikanSaldo?->metodePenarikan?->nama_metode ?? '-' }}</div>
                        </td>
                        <td data-label="Perubahan Status">
                            <span style="font-size:12px;color:#64748b;">{{ $log->labelStatus($log->status_lama) }}</span>
                            <span style="margin:0 4px;color:#94a3b8;">→</span>
                            <span style="font-size:12px;font-weight:700;color:#0f172a;">{{ $log->labelStatus($log->status_baru) }}</span>
                        </td>
                        <td data-label="Diubah Oleh">{{ $log->diubahOleh?->nama ?? 'Sistem' }}</td>
                        <td data-label="Catatan" style="font-size:12px;color:#475569;max-width:260px;">{{ $log->catatan ?: '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="empty-table">Belum ada aktivitas log penarikan saldo yang tercatat.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($logs->hasPages())
        <div class="table-bottom">
            {{ $logs->links() }}
        </div>
    @endif
</div>
@endsection