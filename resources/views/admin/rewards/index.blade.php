@extends('layouts.admin')
@section('title', 'Katalog Reward')
@section('breadcrumb', 'Katalog Reward')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/gracia_p11_p12.css') }}?v={{ file_exists(public_path('css/gracia_p11_p12.css')) ? filemtime(public_path('css/gracia_p11_p12.css')) : '1' }}">
@endpush

@section('content')
<div class="page-heading">
    <div>
        <div class="eyebrow">REWARD · KATALOG PENUKARAN</div>
        <h1>Katalog Reward</h1>
        <p>Kelola daftar reward dan produk daur ulang yang dapat ditukar oleh nasabah.</p>
    </div>
    <div class="heading-actions">
        <a class="btn btn-outline" href="{{ route('admin.rewards.cetak', request()->query()) }}"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/></svg><span>Cetak Laporan</span></a>
        <a class="btn btn-outline" href="{{ route('admin.rewards.export-csv', request()->query()) }}"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" x2="12" y1="15" y2="3"/></svg><span>Export CSV</span></a>
        <a class="btn btn-primary" href="{{ route('admin.rewards.create') }}">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            <span>Tambah Reward</span>
        </a>
    </div>
</div>

<div class="reward-stats-grid">
    <div class="mini-stat reward-stat-card">
        <div class="stat-icon green">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
        </div>
        <div>
            <small>TOTAL REWARD</small>
            <strong>{{ $totalReward }} <span>item</span></strong>
        </div>
    </div>
    <div class="mini-stat reward-stat-card">
        <div class="stat-icon blue">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="m9 12 2 2 4-4"/></svg>
        </div>
        <div>
            <small>REWARD AKTIF</small>
            <strong>{{ $totalAktif }} <span>tampil di katalog</span></strong>
        </div>
    </div>
    <div class="mini-stat reward-stat-card">
        <div class="stat-icon purple">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z"/><path d="m3.3 7 8.7 5 8.7-5"/><path d="M12 22V12"/></svg>
        </div>
        <div>
            <small>TOTAL UNIT STOK</small>
            <strong>{{ number_format($totalStokUnit, 0, ',', '.') }} <span>unit</span></strong>
        </div>
    </div>
    <div class="mini-stat reward-stat-card">
        <div class="stat-icon orange">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
        </div>
        <div>
            <small>STOK HABIS</small>
            <strong style="color: {{ $totalStokHabis > 0 ? '#c2410c' : '#0f172a' }};">{{ $totalStokHabis }} <span>perlu restok</span></strong>
        </div>
    </div>
</div>

<div class="panel">
    <div class="data-toolbar">
        <div>
            <h3>Daftar Reward</h3>
            <p>{{ $rewards->total() }} reward ditemukan</p>
        </div>
        <form class="toolbar-actions" method="GET" action="{{ route('admin.rewards.index') }}">
            <input class="data-search" type="search" name="q" value="{{ $q }}" placeholder="Cari nama atau deskripsi reward...">
            <select name="status" class="toolbar-select" aria-label="Filter status reward">
                <option value="">Semua Status</option>
                <option value="aktif" @selected($status === 'aktif')>Aktif</option>
                <option value="nonaktif" @selected($status === 'nonaktif')>Nonaktif</option>
                <option value="habis" @selected($status === 'habis')>Stok Habis</option>
            </select>
            <button class="btn btn-outline" type="submit">Cari</button>
            @if($q || $status)
                <a class="btn btn-outline" href="{{ route('admin.rewards.index') }}">Reset</a>
            @endif
        </form>
    </div>

    <div class="table-scroll">
        <table class="table-responsive-cards">
            <thead>
                <tr>
                    <th>NAMA REWARD</th>
                    <th>POIN DIBUTUHKAN</th>
                    <th>STOK TERSEDIA</th>
                    <th>STATUS</th>
                    <th class="align-right">AKSI</th>
                </tr>
            </thead>
            <tbody>
                @forelse($rewards as $item)
                    <tr>
                        <td data-label="Nama Reward">
                            <strong>{{ $item->nama_reward }}</strong>
                            @if($item->deskripsi)
                                <div class="table-subtext">{{ Str::limit($item->deskripsi, 70) }}</div>
                            @endif
                        </td>
                        <td data-label="Poin Dibutuhkan"><strong>{{ number_format($item->poin_harga, 0, ',', '.') }}</strong> poin</td>
                        <td data-label="Stok Tersedia">
                            @if($item->stok > 0)
                                <span class="stock-badge ok">{{ $item->stok }} unit</span>
                            @else
                                <span class="stock-badge empty">Habis</span>
                            @endif
                        </td>
                        <td data-label="Status">
                            <span class="status {{ $item->status_aktif ? 'success' : 'inactive' }}">
                                {{ $item->status_aktif ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td data-label="Aksi" class="td-actions">
                            <div class="action-group">
                                <a class="act-btn view" href="{{ route('admin.rewards.show', $item) }}" title="Detail">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
                                    <span>Detail</span>
                                </a>
                                <a class="act-btn edit" href="{{ route('admin.rewards.edit', $item) }}" title="Edit">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"/></svg>
                                    <span>Edit</span>
                                </a>
                                <form method="POST" action="{{ route('admin.rewards.status', $item) }}" style="margin:0;display:inline-flex;">
                                    @csrf
                                    @method('PATCH')
                                    <button class="act-btn {{ $item->status_aktif ? 'status-deactivate' : 'status-activate' }}" type="submit" title="{{ $item->status_aktif ? 'Nonaktifkan' : 'Aktifkan' }}">
                                        @if($item->status_aktif)
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="4.93" y1="4.93" x2="19.07" y2="19.07"/></svg>
                                            <span>Nonaktifkan</span>
                                        @else
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                                            <span>Aktifkan</span>
                                        @endif
                                    </button>
                                </form>
                                <form method="POST" action="{{ route('admin.rewards.destroy', $item) }}"
                                      data-gracia-confirm="Hapus reward {{ $item->nama_reward }}?" style="margin:0;display:inline-flex;">
                                    @csrf
                                    @method('DELETE')
                                    <button class="act-btn delete" type="submit" title="Hapus">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/></svg>
                                        <span>Hapus</span>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="empty-table">
                            <div class="empty-state-box">
                                <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect width="18" height="18" x="3" y="3" rx="2"/><path d="M3 9h18"/><path d="M9 21V9"/></svg>
                                <p>Belum ada katalog reward atau data tidak ditemukan.</p>
                                <a class="btn btn-primary btn-sm" href="{{ route('admin.rewards.create') }}">+ Tambah Data</a>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($rewards->hasPages())
        <div class="table-bottom">
            {{ $rewards->links() }}
        </div>
    @endif
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/gracia_p11_p12.js') }}?v={{ file_exists(public_path('js/gracia_p11_p12.js')) ? filemtime(public_path('js/gracia_p11_p12.js')) : '1' }}"></script>
@endpush
