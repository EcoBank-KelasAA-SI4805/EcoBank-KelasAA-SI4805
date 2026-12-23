@extends('layouts.admin')
@section('title', 'Metode Penarikan')
@section('breadcrumb', 'Metode Penarikan')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/gracia_p11_p12.css') }}?v={{ file_exists(public_path('css/gracia_p11_p12.css')) ? filemtime(public_path('css/gracia_p11_p12.css')) : '1' }}">
@endpush

@section('content')
<div class="page-heading">
    <div>
        <div class="eyebrow">PENARIKAN · JALUR PENCAIRAN</div>
        <h1>Metode Penarikan</h1>
        <p>Kelola jalur pencairan saldo tabungan nasabah (Transfer Bank, E-Wallet, dan Kasir Tunai).</p>
    </div>
    <div class="heading-actions">
        <a class="btn btn-outline" href="{{ route('admin.metode-penarikan.rekap') }}"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="8" x2="21" y1="6" y2="6"/><line x1="8" x2="21" y1="12" y2="12"/><line x1="8" x2="21" y1="18" y2="18"/><path d="M3 6h.01M3 12h.01M3 18h.01"/></svg><span>Rekap Pencairan</span></a>
        <a class="btn btn-outline" href="{{ route('admin.metode-penarikan.export-csv', request()->query()) }}"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" x2="12" y1="15" y2="3"/></svg><span>Export CSV</span></a>
        <a class="btn btn-primary" href="{{ route('admin.metode-penarikan.create') }}">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            <span>Tambah Metode</span>
        </a>
    </div>
</div>

<div class="reward-stats-grid">
    <div class="mini-stat reward-stat-card">
        <div class="stat-icon green">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect width="20" height="14" x="2" y="5" rx="2"/><line x1="2" x2="22" y1="10" y2="10"/></svg>
        </div>
        <div>
            <small>TOTAL METODE</small>
            <strong>{{ $totalMetode }} <span>jalur</span></strong>
        </div>
    </div>
    <div class="mini-stat reward-stat-card">
        <div class="stat-icon blue">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="m9 12 2 2 4-4"/></svg>
        </div>
        <div>
            <small>METODE AKTIF</small>
            <strong>{{ $totalAktif }} <span>siap dipilih</span></strong>
        </div>
    </div>
    <div class="mini-stat reward-stat-card">
        <div class="stat-icon purple">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2v20"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
        </div>
        <div>
            <small>KASIR TUNAI</small>
            <strong>{{ $totalTunai }} <span>loket</span></strong>
        </div>
    </div>
    <div class="mini-stat reward-stat-card">
        <div class="stat-icon orange">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect width="14" height="20" x="5" y="2" rx="2" ry="2"/><path d="M12 18h.01"/></svg>
        </div>
        <div>
            <small>TRANSFER & E-WALLET</small>
            <strong>{{ $totalDigital }} <span>digital</span></strong>
        </div>
    </div>
</div>

<div class="panel">
    <div class="data-toolbar">
        <div>
            <h3>Daftar Metode Penarikan</h3>
            <p>{{ $metodeList->total() }} metode ditemukan</p>
        </div>
        <form class="toolbar-actions" method="GET" action="{{ route('admin.metode-penarikan.index') }}">
            <input class="data-search" type="search" name="q" value="{{ $q }}" placeholder="Cari nama atau petunjuk metode...">
            <select name="kategori" class="toolbar-select" aria-label="Filter kategori metode">
                <option value="">Semua Kategori</option>
                <option value="tunai" @selected($kategori === 'tunai')>Kasir Tunai</option>
                <option value="transfer" @selected($kategori === 'transfer')>Transfer Bank</option>
                <option value="ewallet" @selected($kategori === 'ewallet')>E-Wallet</option>
            </select>
            <select name="status" class="toolbar-select" aria-label="Filter status metode">
                <option value="">Semua Status</option>
                <option value="aktif" @selected($status === 'aktif')>Aktif</option>
                <option value="nonaktif" @selected($status === 'nonaktif')>Nonaktif</option>
            </select>
            <button class="btn btn-outline" type="submit">Cari</button>
            @if($q || $kategori || $status)
                <a class="btn btn-outline" href="{{ route('admin.metode-penarikan.index') }}">Reset</a>
            @endif
        </form>
    </div>

    <div class="table-scroll">
        <table class="table-responsive-cards">
            <thead>
                <tr>
                    <th>NAMA METODE</th>
                    <th>KATEGORI</th>
                    <th>MINIMAL TARIK</th>
                    <th>STATUS</th>
                    <th class="align-right">AKSI</th>
                </tr>
            </thead>
            <tbody>
                @forelse($metodeList as $item)
                    <tr>
                        <td data-label="Nama Metode">
                            <strong>{{ $item->nama_metode }}</strong>
                            @if($item->deskripsi)
                                <div class="table-subtext">{{ Str::limit($item->deskripsi, 70) }}</div>
                            @endif
                        </td>
                        <td data-label="Kategori">
                            <span class="kategori-pill {{ $item->kategoriClass() }}">
                                {{ $item->kategoriLabel() }}
                            </span>
                        </td>
                        <td data-label="Minimal Tarik"><strong>Rp&nbsp;{{ number_format($item->minimal_tarik, 0, ',', '.') }}</strong></td>
                        <td data-label="Status">
                            <span class="status {{ $item->status_aktif ? 'success' : 'inactive' }}">
                                {{ $item->status_aktif ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td data-label="Aksi" class="td-actions">
                            <div class="action-group">
                                <a class="act-btn view" href="{{ route('admin.metode-penarikan.show', $item) }}" title="Detail">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
                                    <span>Detail</span>
                                </a>
                                <a class="act-btn edit" href="{{ route('admin.metode-penarikan.edit', $item) }}" title="Edit">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"/></svg>
                                    <span>Edit</span>
                                </a>
                                <form method="POST" action="{{ route('admin.metode-penarikan.status', $item) }}" style="margin:0;display:inline-flex;">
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
                                <form method="POST" action="{{ route('admin.metode-penarikan.destroy', $item) }}"
                                      data-gracia-confirm="Hapus metode penarikan {{ $item->nama_metode }}?" style="margin:0;display:inline-flex;">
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
                                <p>Belum ada metode penarikan atau data tidak ditemukan.</p>
                                <a class="btn btn-primary btn-sm" href="{{ route('admin.metode-penarikan.create') }}">+ Tambah Data</a>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($metodeList->hasPages())
        <div class="table-bottom">
            {{ $metodeList->links() }}
        </div>
    @endif
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/gracia_p11_p12.js') }}?v={{ file_exists(public_path('js/gracia_p11_p12.js')) ? filemtime(public_path('js/gracia_p11_p12.js')) : '1' }}"></script>
@endpush
