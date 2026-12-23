@extends('layouts.admin')
@section('title', 'Katalog Reward')
@section('breadcrumb', 'Katalog Reward')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/gracia_p11_p12.css') }}?v={{ file_exists(public_path('css/gracia_p11_p12.css')) ? filemtime(public_path('css/gracia_p11_p12.css')) : '1' }}">
@endpush

@section('content')
<div class="page-heading">
    <div>
        <h1>Katalog Reward</h1>
        <p>Kelola daftar reward dan produk daur ulang yang dapat ditukar oleh nasabah.</p>
    </div>
    <div class="heading-actions">
        <a class="btn btn-outline" href="{{ route('admin.rewards.cetak', request()->query()) }}">Cetak Laporan</a>
        <a class="btn btn-outline" href="{{ route('admin.rewards.export-csv', request()->query()) }}">Export CSV</a>
        <a class="btn btn-primary" href="{{ route('admin.rewards.create') }}">＋ Tambah Reward</a>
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
        <table>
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
                        <td>
                            <strong>{{ $item->nama_reward }}</strong>
                            @if($item->deskripsi)
                                <div class="table-subtext">{{ Str::limit($item->deskripsi, 70) }}</div>
                            @endif
                        </td>
                        <td><strong>{{ number_format($item->poin_harga, 0, ',', '.') }}</strong> poin</td>
                        <td>
                            @if($item->stok > 0)
                                <span class="stock-badge ok">{{ $item->stok }} unit</span>
                            @else
                                <span class="stock-badge empty">Habis</span>
                            @endif
                        </td>
                        <td>
                            <span class="status {{ $item->status_aktif ? 'success' : 'inactive' }}">
                                {{ $item->status_aktif ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td>
                            <div class="row-actions">
                                <a class="action-btn" href="{{ route('admin.rewards.show', $item) }}">Detail</a>
                                <a class="action-btn" href="{{ route('admin.rewards.edit', $item) }}">Edit</a>
                                <form method="POST" action="{{ route('admin.rewards.status', $item) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button class="action-btn {{ $item->status_aktif ? 'warn' : 'activate' }}" type="submit">
                                        {{ $item->status_aktif ? 'Nonaktifkan' : 'Aktifkan' }}
                                    </button>
                                </form>
                                <form method="POST" action="{{ route('admin.rewards.destroy', $item) }}"
                                      data-gracia-confirm="Hapus reward {{ $item->nama_reward }}?">
                                    @csrf
                                    @method('DELETE')
                                    <button class="action-btn delete" type="submit">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="empty-table">Belum ada katalog reward atau data tidak ditemukan.</td>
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
