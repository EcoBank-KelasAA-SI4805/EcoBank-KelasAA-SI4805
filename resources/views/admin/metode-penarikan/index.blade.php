@extends('layouts.admin')
@section('title', 'Metode Penarikan')
@section('breadcrumb', 'Metode Penarikan')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/gracia_p11_p12.css') }}?v={{ file_exists(public_path('css/gracia_p11_p12.css')) ? filemtime(public_path('css/gracia_p11_p12.css')) : '1' }}">
@endpush

@section('content')
<div class="page-heading">
    <div>
        <h1>Metode Penarikan</h1>
        <p>Kelola jalur pencairan saldo tabungan nasabah (Transfer Bank, E-Wallet, dan Kasir Tunai).</p>
    </div>
    <div class="heading-actions">
        <a class="btn btn-outline" href="{{ route('admin.metode-penarikan.export-csv', request()->query()) }}">Export CSV</a>
        <a class="btn btn-outline" href="{{ route('admin.metode-penarikan.rekap') }}">Rekap Pencairan</a>
        <a class="btn btn-primary" href="{{ route('admin.metode-penarikan.create') }}">＋ Tambah Metode</a>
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
        <table>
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
                        <td>
                            <strong>{{ $item->nama_metode }}</strong>
                            @if($item->deskripsi)
                                <div class="table-subtext">{{ Str::limit($item->deskripsi, 70) }}</div>
                            @endif
                        </td>
                        <td>
                            <span class="kategori-pill {{ $item->kategoriClass() }}">
                                {{ $item->kategoriLabel() }}
                            </span>
                        </td>
                        <td><strong>Rp {{ number_format($item->minimal_tarik, 0, ',', '.') }}</strong></td>
                        <td>
                            <span class="status {{ $item->status_aktif ? 'success' : 'inactive' }}">
                                {{ $item->status_aktif ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td>
                            <div class="row-actions">
                                <a class="action-btn" href="{{ route('admin.metode-penarikan.show', $item) }}">Detail</a>
                                <a class="action-btn" href="{{ route('admin.metode-penarikan.edit', $item) }}">Edit</a>
                                <form method="POST" action="{{ route('admin.metode-penarikan.status', $item) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button class="action-btn {{ $item->status_aktif ? 'warn' : 'activate' }}" type="submit">
                                        {{ $item->status_aktif ? 'Nonaktifkan' : 'Aktifkan' }}
                                    </button>
                                </form>
                                <form method="POST" action="{{ route('admin.metode-penarikan.destroy', $item) }}"
                                      data-gracia-confirm="Hapus metode penarikan {{ $item->nama_metode }}?">
                                    @csrf
                                    @method('DELETE')
                                    <button class="action-btn delete" type="submit">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="empty-table">Belum ada metode penarikan atau data tidak ditemukan.</td>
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
