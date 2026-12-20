@extends('layouts.admin')
@section('title', 'Setoran Sampah')
@section('breadcrumb', 'Setoran Sampah')

@section('content')
<div class="page-heading">
    <div>
        <div class="eyebrow">
            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3v12"/><path d="m16 11-4 4-4-4"/><path d="M4 17v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-2"/></svg>
            P-15 · TRANSAKSI
        </div>
        <h1>Setoran Sampah</h1>
        <p>Catat setoran sampah nasabah. Total rupiah dihitung otomatis dari berat × harga per kg dan langsung menambah saldo nasabah.</p>
    </div>
    <a class="btn btn-primary" href="{{ route('admin.setoran.create') }}">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
        Catat Setoran
    </a>
</div>

<div class="stats-grid" style="grid-template-columns: repeat(3, minmax(0, 1fr));">
    <article class="stat-card">
        <div class="stat-top">
            <span>JUMLAH TRANSAKSI</span>
            <div class="stat-icon blue">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
            </div>
        </div>
        <div class="stat-value">{{ $totalTransaksi }} <small>setoran</small></div>
        <div class="stat-accent blue-accent"></div>
    </article>
    <article class="stat-card">
        <div class="stat-top">
            <span>TOTAL BERAT</span>
            <div class="stat-icon purple">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 3v18"/><path d="M5 7h14"/><path d="m5 7-3 7a3 3 0 0 0 6 0Z"/><path d="m19 7-3 7a3 3 0 0 0 6 0Z"/></svg>
            </div>
        </div>
        <div class="stat-value">{{ number_format($totalBerat, 2, ',', '.') }} <small>kg</small></div>
        <div class="stat-accent purple-accent"></div>
    </article>
    <article class="stat-card">
        <div class="stat-top">
            <span>TOTAL NILAI SETORAN</span>
            <div class="stat-icon green">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2v20"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
            </div>
        </div>
        <div class="stat-value">Rp {{ number_format($totalRupiah, 0, ',', '.') }}</div>
        <div class="stat-accent green-accent"></div>
    </article>
</div>

<div class="panel">
    <div class="data-toolbar">
        <div>
            <h3>Riwayat Setoran</h3>
            <p>{{ $setoran->total() }} setoran ditemukan</p>
        </div>
        <form class="toolbar-actions" method="GET" action="{{ route('admin.setoran.index') }}">
            <select class="data-search" name="nasabah_id" style="width: auto;">
                <option value="">Semua Nasabah</option>
                @foreach($nasabahList as $n)
                    <option value="{{ $n->id }}" @selected($nasabahId == $n->id)>{{ $n->nama }}</option>
                @endforeach
            </select>
            <label style="display: inline-flex; align-items: center; gap: 6px; font-size: 12px; font-weight: 600; color: #475569;">
                Dari:
                <input class="data-search" type="date" name="dari" value="{{ $dari }}" style="width: auto;">
            </label>
            <label style="display: inline-flex; align-items: center; gap: 6px; font-size: 12px; font-weight: 600; color: #475569;">
                Sampai:
                <input class="data-search" type="date" name="sampai" value="{{ $sampai }}" style="width: auto;">
            </label>
            <button class="btn btn-outline" type="submit">Filter</button>
            @if($dari || $sampai || $nasabahId)
                <a class="btn btn-outline" href="{{ route('admin.setoran.index') }}">Reset</a>
            @endif
        </form>
    </div>

    <div class="table-scroll">
        <table>
            <thead>
                <tr>
                    <th>TANGGAL</th>
                    <th>NASABAH</th>
                    <th>JENIS</th>
                    <th>TOTAL BERAT</th>
                    <th>TOTAL RUPIAH</th>
                    <th>PETUGAS</th>
                    <th class="align-right">AKSI</th>
                </tr>
            </thead>
            <tbody>
                @forelse($setoran as $item)
                    <tr>
                        <td><strong style="color: #0f172a;">{{ $item->tanggal->format('d M Y') }}</strong></td>
                        <td>
                            <div>
                                <strong>{{ $item->nasabah?->nama ?? '-' }}</strong>
                                <small style="display:block; color:#64748b;">{{ $item->nasabah?->rw ? 'RW ' . $item->nasabah->rw : '' }}</small>
                            </div>
                        </td>
                        <td>{{ $item->detail_count }} jenis</td>
                        <td>{{ number_format($item->total_berat, 2, ',', '.') }} kg</td>
                        <td><strong style="color: #166534;">Rp {{ number_format($item->total_rupiah, 0, ',', '.') }}</strong></td>
                        <td>{{ $item->petugas?->nama ?? '-' }}</td>
                        <td>
                            <div class="action-group">
                                <a class="act-btn view" href="{{ route('admin.setoran.show', $item) }}" title="Lihat Detail">
                                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
                                    <span>Detail</span>
                                </a>
                                <a class="act-btn edit" href="{{ route('admin.setoran.edit', $item) }}" title="Koreksi Setoran">
                                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"/></svg>
                                    <span>Koreksi</span>
                                </a>
                                <form method="POST" action="{{ route('admin.setoran.destroy', $item) }}" onsubmit="return confirm('Hapus setoran ini? Saldo nasabah akan dikurangi Rp {{ number_format($item->total_rupiah, 0, ',', '.') }}.')" style="margin: 0; display: inline-flex;">
                                    @csrf
                                    @method('DELETE')
                                    <button class="act-btn delete" type="submit" title="Hapus Setoran">
                                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/><line x1="10" x2="10" y1="11" y2="17"/><line x1="14" x2="14" y1="11" y2="17"/></svg>
                                        <span>Hapus</span>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="empty-table">Belum ada setoran atau data tidak ditemukan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($setoran->hasPages())
        <div class="table-bottom">
            {{ $setoran->links() }}
        </div>
    @endif
</div>
@endsection
