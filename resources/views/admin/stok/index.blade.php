@extends('layouts.admin')
@section('title', 'Inventaris Stok Gudang')
@section('breadcrumb', 'Stok Gudang')

@section('content')
<div class="page-heading">
    <div>
        <div class="eyebrow"><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M22 8.35V20a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V8.35A2 2 0 0 1 3.26 6.5l8-3.2a2 2 0 0 1 1.48 0l8 3.2A2 2 0 0 1 22 8.35Z"/><path d="M6 18h12"/><path d="M6 14h12"/><rect width="12" height="12" x="6" y="10"/></svg> P-19 · INVENTARIS STOK GUDANG</div>
        <h1>Inventaris Stok Gudang</h1>
        <p>Pantau stok sampah per jenis di gudang. Stok dihitung dari setoran nasabah ditambah mutasi manual dan penyesuaian opname.</p>
    </div>
    <div class="heading-actions">
        <a class="btn btn-outline" href="{{ route('admin.stok.riwayat') }}">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
            <span>Riwayat Mutasi</span>
        </a>
        <a class="btn btn-primary" href="{{ route('admin.stok.create') }}">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            <span>Catat Stok Masuk/Keluar</span>
        </a>
    </div>
</div>

<div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(220px, 1fr)); gap:14px; margin-bottom:20px;">
    <div style="background:#fff; border:1px solid var(--line); border-radius:var(--radius); padding:14px 18px; display:flex; align-items:center; gap:12px;">
        <div class="stat-icon green"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 8.35V20a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V8.35A2 2 0 0 1 3.26 6.5l8-3.2a2 2 0 0 1 1.48 0l8 3.2A2 2 0 0 1 22 8.35Z"/><path d="M6 18h12"/><path d="M6 14h12"/><rect width="12" height="12" x="6" y="10"/></svg></div>
        <div><small style="font-size:12px; color:#64748b; font-weight:700;">TOTAL STOK GUDANG</small><strong style="font-size:19px; color:#0f172a; display:block;">{{ number_format($statistik['total_stok'], 2, ',', '.') }} <span style="font-size:12px; font-weight:500;">kg</span></strong></div>
    </div>
    <div style="background:#fff; border:1px solid var(--line); border-radius:var(--radius); padding:14px 18px; display:flex; align-items:center; gap:12px;">
        <div class="stat-icon blue"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="m9 12 2 2 4-4"/></svg></div>
        <div><small style="font-size:12px; color:#64748b; font-weight:700;">JENIS DENGAN STOK</small><strong style="font-size:19px; color:#0f172a; display:block;">{{ $statistik['jenis_tersedia'] }} <span style="font-size:12px; font-weight:500;">jenis</span></strong></div>
    </div>
    <div style="background:#fff; border:1px solid var(--line); border-radius:var(--radius); padding:14px 18px; display:flex; align-items:center; gap:12px;">
        <div class="stat-icon orange"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 3v18h18"/><path d="m19 9-5 5-4-4-3 3"/></svg></div>
        <div><small style="font-size:12px; color:#64748b; font-weight:700;">MUTASI BULAN INI</small><strong style="font-size:19px; color:#0f172a; display:block;">{{ $statistik['mutasi_bulan_ini'] }} <span style="font-size:12px; font-weight:500;">catatan</span></strong></div>
    </div>
</div>

<div class="panel">
    <div class="data-toolbar">
        <div>
            <h3>Stok per Jenis Sampah</h3>
            <p>{{ $jenisList->count() }} jenis sampah ditampilkan</p>
        </div>
        <form class="toolbar-actions" method="GET" action="{{ route('admin.stok.index') }}">
            <input class="data-search" type="search" name="q" value="{{ $q }}" placeholder="Cari jenis sampah..." style="width:200px;">
            <select name="kategori" class="data-search" style="width:150px;">
                <option value="">Semua Kategori</option>
                @foreach($kategoriList as $kat)
                    <option value="{{ $kat }}" @selected($kategori === $kat)>{{ $kat }}</option>
                @endforeach
            </select>
            <button class="btn btn-outline" type="submit">Filter</button>
            @if($q || $kategori)
                <a class="btn btn-outline" href="{{ route('admin.stok.index') }}">Reset</a>
            @endif
        </form>
    </div>

    <div class="table-scroll">
        <table class="table-responsive-cards">
            <thead>
                <tr>
                    <th>JENIS SAMPAH</th>
                    <th class="align-right">DARI SETORAN</th>
                    <th class="align-right">MASUK MANUAL</th>
                    <th class="align-right">KELUAR</th>
                    <th class="align-right">PENYESUAIAN</th>
                    <th class="align-right">STOK SAAT INI</th>
                    <th>MUTASI TERAKHIR</th>
                    <th class="align-right">AKSI</th>
                </tr>
            </thead>
            <tbody>
                @forelse($jenisList as $jenis)
                    @php $s = $jenis->stok; @endphp
                    <tr>
                        <td data-label="Jenis Sampah">
                            <strong>{{ $jenis->nama_jenis }}</strong>
                            <div style="font-size:12px; color:#64748b;">{{ $jenis->kategori }}@unless($jenis->status_aktif) · <span style="color:#b91c1c;">nonaktif</span>@endunless</div>
                        </td>
                        <td class="align-right" data-label="Dari Setoran">{{ number_format($s['setoran'], 2, ',', '.') }}</td>
                        <td class="align-right" style="color:#166534;" data-label="Masuk Manual">+{{ number_format($s['masuk'], 2, ',', '.') }}</td>
                        <td class="align-right" style="color:#b91c1c;" data-label="Keluar">−{{ number_format($s['keluar'], 2, ',', '.') }}</td>
                        <td class="align-right" data-label="Penyesuaian">{{ $s['penyesuaian'] > 0 ? '+' : ($s['penyesuaian'] < 0 ? '−' : '') }}{{ number_format(abs($s['penyesuaian']), 2, ',', '.') }}</td>
                        <td class="align-right" data-label="Stok Saat Ini"><strong style="font-size:15px;">{{ number_format($s['stok'], 2, ',', '.') }} kg</strong></td>
                        <td data-label="Mutasi Terakhir">{{ $s['terakhir'] ? \Illuminate\Support\Carbon::parse($s['terakhir'])->translatedFormat('d M Y') : '—' }}</td>
                        <td data-label="Aksi" class="td-actions">
                            <div class="action-group">
                                <a class="act-btn view" href="{{ route('admin.stok.show', $jenis) }}" title="Detail & Riwayat">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
                                    <span>Detail</span>
                                </a>
                                <a class="act-btn edit" href="{{ route('admin.stok.opname', $jenis) }}" title="Stok Opname">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
                                    <span>Opname</span>
                                </a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="empty-table">
                            <div class="empty-state-box">
                                <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect width="18" height="18" x="3" y="3" rx="2"/><path d="M3 9h18"/><path d="M9 21V9"/></svg>
                                <p>Belum ada jenis sampah atau data tidak ditemukan.</p>
                                <a class="btn btn-primary btn-sm" href="{{ route('admin.stok.create') }}">+ Tambah Data</a>
                            </div>
                        </td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection