@extends('layouts.admin')

@section('title', 'Penjualan ke Pengepul · EcoBank')
@section('breadcrumb', 'Penjualan ke Pengepul')

@section('content')
<style>
    .kpi-grid-sales { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 16px; margin-bottom: 24px; }
    .pill-jenis { display: inline-flex; padding: 4px 11px; border-radius: 999px; font-size: 11.5px; font-weight: 700; background: var(--green-soft); color: var(--green-dark); border: 1px solid var(--green-border); }
    .mobile-cards { display: none; padding: 14px; gap: 12px; flex-direction: column; }
    .mobile-card { background: #ffffff; border: 1px solid var(--line); border-radius: 16px; padding: 16px; display: flex; flex-direction: column; gap: 10px; box-shadow: var(--shadow-sm); }
    @media (max-width: 767px) {
        .kpi-grid-sales { grid-template-columns: 1fr; }
        .desktop-table { display: none; }
        .mobile-cards { display: flex; }
    }
</style>

<div class="page-heading">
    <div>
        <div class="eyebrow">P-17 · TRANSAKSI PENJUALAN</div>
        <h1>Penjualan ke Pengepul</h1>
        <p>Catat transaksi penjualan sampah terkumpul ke pengepul, pantau total pendapatan, dan sesuaikan stok gudang secara otomatis.</p>
    </div>
    <div class="heading-actions">
        <a class="btn btn-outline" href="{{ route('admin.penjualan.export-csv', request()->query()) }}">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" x2="12" y1="15" y2="3"/></svg>
            <span>Export CSV</span>
        </a>
        <a class="btn btn-outline" href="{{ route('admin.penjualan.cetak', request()->query()) }}" target="_blank">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect width="12" height="8" x="6" y="14"/></svg>
            <span>Cetak Laporan</span>
        </a>
        <a class="btn btn-primary" href="{{ route('admin.penjualan.create') }}">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            <span>Catat Penjualan</span>
        </a>
    </div>
</div>

<div class="kpi-grid-sales">
    <article class="stat-card">
        <div class="stat-top">
            <span>TOTAL PENDAPATAN</span>
            <div class="stat-icon green">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2v20"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
            </div>
        </div>
        <div class="stat-value" style="color: var(--green-dark);">Rp {{ number_format($totalPendapatan ?? 0, 0, ',', '.') }}</div>
        <div class="stat-foot neutral">{{ !empty($isFiltered) ? 'Sesuai filter aktif' : 'Akumulasi pendapatan penjualan' }}</div>
        <div class="stat-accent" style="background: var(--green);"></div>
    </article>

    <article class="stat-card">
        <div class="stat-top">
            <span>TOTAL BERAT TERJUAL</span>
            <div class="stat-icon orange">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z"/></svg>
            </div>
        </div>
        <div class="stat-value">{{ number_format($totalBerat ?? 0, 2, ',', '.') }} <small>kg</small></div>
        <div class="stat-foot neutral">{{ !empty($isFiltered) ? 'Sesuai filter aktif' : 'Total sampah terjual ke pengepul' }}</div>
        <div class="stat-accent" style="background: #f59e0b;"></div>
    </article>

    <article class="stat-card">
        <div class="stat-top">
            <span>TOTAL TRANSAKSI</span>
            <div class="stat-icon blue">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
            </div>
        </div>
        <div class="stat-value">{{ $totalTransaksi ?? 0 }} <small>transaksi</small></div>
        <div class="stat-foot neutral">{{ !empty($isFiltered) ? 'Sesuai filter aktif' : 'Tercatat resmi di sistem' }}</div>
        <div class="stat-accent" style="background: #3b82f6;"></div>
    </article>
</div>

<div class="panel">
    <div class="data-toolbar">
        <div>
            <h3>Daftar Penjualan</h3>
            <p>{{ $penjualan->total() }} transaksi ditemukan</p>
        </div>

        <form class="toolbar-actions" method="GET" action="{{ route('admin.penjualan.index') }}">
            <input class="data-search" type="search" name="q" value="{{ $q }}" placeholder="Cari pengepul / jenis..." style="width: 190px;">
            <select name="pengepul_id">
                <option value="Semua">Semua Pengepul</option>
                @foreach($daftarPengepul as $p)
                    <option value="{{ $p->id }}" {{ (string) $pengepulId === (string) $p->id ? 'selected' : '' }}>{{ $p->nama }}</option>
                @endforeach
            </select>
            <select name="jenis_sampah_id">
                <option value="Semua">Semua Jenis Sampah</option>
                @foreach($daftarJenisSampah as $j)
                    <option value="{{ $j->id }}" {{ (string) $jenisSampahId === (string) $j->id ? 'selected' : '' }}>{{ $j->nama_jenis }}</option>
                @endforeach
            </select>
            <input class="date-input" type="date" name="start_date" value="{{ $startDate }}" title="Tanggal awal">
            <input class="date-input" type="date" name="end_date" value="{{ $endDate }}" title="Tanggal akhir">
            <button class="btn btn-outline" type="submit">Filter</button>
            @if(!empty($isFiltered))
                <a class="btn btn-outline" href="{{ route('admin.penjualan.index') }}">Reset</a>
            @endif
        </form>
    </div>

    <div class="desktop-table table-scroll">
        <table>
            <thead>
                <tr>
                    <th>TANGGAL</th>
                    <th>PENGEPUL</th>
                    <th>JENIS SAMPAH</th>
                    <th style="text-align: right;">BERAT</th>
                    <th style="text-align: right;">HARGA/KG</th>
                    <th style="text-align: right;">TOTAL PENDAPATAN</th>
                    <th style="text-align: right;">AKSI</th>
                </tr>
            </thead>
            <tbody>
                @forelse($penjualan as $item)
                    <tr>
                        <td><strong>{{ \Carbon\Carbon::parse($item->tanggal_penjualan)->format('d M Y') }}</strong></td>
                        <td>{{ $item->pengepul->nama ?? '—' }}</td>
                        <td><span class="pill-jenis">{{ $item->jenisSampah->nama_jenis ?? '—' }}</span></td>
                        <td style="text-align: right;">{{ number_format($item->berat_kg, 2, ',', '.') }} kg</td>
                        <td style="text-align: right;">Rp {{ number_format($item->harga_jual_per_kg, 0, ',', '.') }}</td>
                        <td style="text-align: right;"><strong style="color: var(--green-dark);">Rp {{ number_format($item->total_pendapatan, 0, ',', '.') }}</strong></td>
                        <td>
                            <div class="action-group">
                                <a class="act-btn view" href="{{ route('admin.penjualan.show', $item) }}" title="Detail">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
                                    <span>Detail</span>
                                </a>
                                <a class="act-btn edit" href="{{ route('admin.penjualan.edit', $item) }}" title="Edit">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"/></svg>
                                    <span>Edit</span>
                                </a>
                                <form method="POST" action="{{ route('admin.penjualan.destroy', $item) }}" onsubmit="return confirm('Hapus penjualan ini? Stok gudang akan dikembalikan otomatis.')" style="margin:0;display:inline-flex;">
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
                        <td colspan="7" class="empty-table">Belum ada data penjualan ke pengepul.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mobile-cards">
        @forelse($penjualan as $item)
            <div class="mobile-card">
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <span class="pill-jenis">{{ $item->jenisSampah->nama_jenis ?? '—' }}</span>
                    <strong style="color: var(--green-dark);">Rp {{ number_format($item->total_pendapatan, 0, ',', '.') }}</strong>
                </div>
                <div style="font-size: 13px; color: var(--ink); font-weight: 700;">{{ $item->pengepul->nama ?? '—' }}</div>
                <div style="font-size: 11.5px; color: var(--muted);">
                    {{ \Carbon\Carbon::parse($item->tanggal_penjualan)->format('d M Y') }} &bull;
                    {{ number_format($item->berat_kg, 2, ',', '.') }} kg &times; Rp {{ number_format($item->harga_jual_per_kg, 0, ',', '.') }}
                </div>
                <div class="action-group" style="padding-top: 8px; border-top: 1px solid var(--line-subtle);">
                    <a class="act-btn view" style="flex: 1;" href="{{ route('admin.penjualan.show', $item) }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
                        <span>Detail</span>
                    </a>
                    <a class="act-btn edit" style="flex: 1;" href="{{ route('admin.penjualan.edit', $item) }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"/></svg>
                        <span>Edit</span>
                    </a>
                    <form method="POST" action="{{ route('admin.penjualan.destroy', $item) }}" onsubmit="return confirm('Hapus penjualan ini? Stok gudang akan dikembalikan otomatis.')" style="flex: 1; display: flex; margin: 0;">
                        @csrf
                        @method('DELETE')
                        <button class="act-btn delete" style="width: 100%;" type="submit">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/></svg>
                            <span>Hapus</span>
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <div class="empty-table">Belum ada data penjualan ke pengepul.</div>
        @endforelse
    </div>

    @if($penjualan->hasPages())
        <div class="table-bottom">{{ $penjualan->links() }}</div>
    @endif
</div>
@endsection
