@extends('layouts.admin')
@section('title', 'Riwayat Penarikan ' . $nasabah->nama)
@section('breadcrumb', 'Penarikan Saldo / Riwayat Nasabah')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/gracia_p11_p12.css') }}?v={{ file_exists(public_path('css/gracia_p11_p12.css')) ? filemtime(public_path('css/gracia_p11_p12.css')) : '1' }}">
@endpush

@section('content')
<div class="page-heading">
    <div>
        <div class="eyebrow">PENARIKAN · RIWAYAT NASABAH</div>
        <h1>Riwayat Penarikan: {{ $nasabah->nama }}</h1>
        <p>Rekap seluruh pengajuan pencairan saldo atas nama nasabah {{ $nasabah->nama }}.</p>
    </div>
    <div class="heading-actions">
        <a class="btn btn-outline" href="{{ route('admin.penarikan-saldo.index') }}">← Semua Penarikan</a>
        <a class="btn btn-primary" href="{{ route('admin.penarikan-saldo.create') }}"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg><span>Ajukan Baru</span></a>
    </div>
</div>

<div class="reward-stats-grid">
    <div class="mini-stat reward-stat-card">
        <div class="stat-icon green">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2v20"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
        </div>
        <div>
            <small>SALDO SAAT INI</small>
            <strong style="color:var(--green-dark);">Rp {{ number_format($nasabah->saldo ?? 0, 0, ',', '.') }}</strong>
        </div>
    </div>
    <div class="mini-stat reward-stat-card">
        <div class="stat-icon blue">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="m9 12 2 2 4-4"/></svg>
        </div>
        <div>
            <small>TOTAL SUDAH DICAIRKAN</small>
            <strong>Rp {{ number_format($totalDicairkan, 0, ',', '.') }}</strong>
        </div>
    </div>
    <div class="mini-stat reward-stat-card">
        <div class="stat-icon orange">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
        </div>
        <div>
            <small>MENUNGGU VERIFIKASI</small>
            <strong>{{ $totalDiajukan }} <span>pengajuan</span></strong>
        </div>
    </div>
</div>

<div class="panel">
    <div class="data-toolbar">
        <div>
            <h3>Daftar Transaksi Penarikan</h3>
            <p>NIK: {{ $nasabah->nik ?: '-' }} · RW {{ $nasabah->rw ?: '-' }}</p>
        </div>
    </div>

    <div class="table-scroll">
        <table class="table-responsive-cards tanpa-sticky tabel-riwayat">
            <thead>
                <tr>
                    <th>TANGGAL</th>
                    <th>METODE</th>
                    <th>NOMINAL</th>
                    <th>STATUS</th>
                    <th>CATATAN</th>
                    <th class="align-right">AKSI</th>
                </tr>
            </thead>
            <tbody>
                @forelse($riwayat as $item)
                    <tr>
                        <td data-label="Tanggal" style="font-size:12px;color:#475569;">{{ $item->created_at?->format('d M Y, H:i') }}</td>
                        <td data-label="Metode"><strong>{{ $item->metodePenarikan?->nama_metode ?? '-' }}</strong></td>
                        <td data-label="Nominal"><strong>Rp {{ number_format($item->jumlah, 0, ',', '.') }}</strong></td>
                        <td data-label="Status"><span class="status {{ $item->statusClass() }}">{{ $item->statusLabel() }}</span></td>
                        <td data-label="Catatan" style="font-size:12px;color:#64748b;">{{ $item->catatan ? Str::limit($item->catatan, 55) : '-' }}</td>
                        <td data-label="Aksi" class="td-actions">
                            <div class="action-group">
                                <a class="act-btn view" href="{{ route('admin.penarikan-saldo.show', $item) }}"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg><span>Detail</span></a>
                                <a class="act-btn view" href="{{ route('admin.penarikan-saldo.struk', $item) }}"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/></svg><span>Struk</span></a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="empty-table">Belum ada riwayat penarikan untuk nasabah ini.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($riwayat->hasPages())
        <div class="table-bottom">
            {{ $riwayat->links() }}
        </div>
    @endif
</div>
@endsection
