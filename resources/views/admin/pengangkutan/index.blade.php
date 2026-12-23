@extends('layouts.admin')

@section('title', 'Pengangkutan ke Pengepul')
@section('breadcrumb', 'Pengangkutan')

@section('content')
<div class="page-heading">
    <div>
        <div class="eyebrow">P-20 · OPERASIONAL ECOBANK</div>
        <h1>Pengangkutan ke Pengepul</h1>
        <p>Kelola jadwal, armada, dan proses pengangkutan sampah ke pengepul.</p>
    </div>
    <div class="heading-actions">
        <a href="{{ route('admin.pengangkutan.create') }}" class="btn btn-primary">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            <span>Tambah Pengangkutan</span>
        </a>
    </div>
</div>

<div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(240px, 1fr)); gap:16px; margin-bottom:24px;">
    <article class="stat-card">
        <div class="stat-top">
            <span>TOTAL DATA PENGANGKUTAN</span>
            <div class="stat-icon green">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h11v12H3z"/><path d="M14 10h4l3 4v4h-7z"/><circle cx="7.5" cy="18" r="2"/><circle cx="17.5" cy="18" r="2"/></svg>
            </div>
        </div>
        <div class="stat-value" style="color: var(--green-dark);">{{ $angkut->total() }} <small>jadwal</small></div>
        <div class="stat-foot neutral">Seluruh data pengangkutan yang tercatat di EcoBank</div>
        <div class="stat-accent" style="background: var(--green);"></div>
    </article>
</div>

<div class="panel">
    <div class="data-toolbar">
        <div>
            <h3>Daftar Data Pengangkutan</h3>
            <p>{{ $angkut->total() }} data tercatat — informasi mitra, kendaraan, sopir, dan status pengangkutan.</p>
        </div>
        <form method="GET" action="{{ route('admin.pengangkutan.index') }}" class="toolbar-actions">
            <select name="status" id="status" aria-label="Filter status pengangkutan">
                <option value="">Semua Status</option>
                <option value="dijadwalkan" @selected($status === 'dijadwalkan')>Dijadwalkan</option>
                <option value="di jalan" @selected($status === 'di jalan')>Di Jalan</option>
                <option value="selesai" @selected($status === 'selesai')>Selesai</option>
            </select>
            <button type="submit" class="btn btn-outline">Filter</button>
            @if($status)
                <a href="{{ route('admin.pengangkutan.index') }}" class="btn btn-outline">Reset</a>
            @endif
        </form>
    </div>

    <div class="table-scroll">
        <table class="table-responsive-cards">
            <thead>
                <tr>
                    <th>NO.</th>
                    <th>TANGGAL</th>
                    <th>PENGEPUL</th>
                    <th>KENDARAAN</th>
                    <th>SOPIR</th>
                    <th>MUATAN</th>
                    <th>STATUS</th>
                    <th style="text-align:right;">AKSI</th>
                </tr>
            </thead>
            <tbody>
                @forelse($angkut as $item)
                    <tr>
                        <td data-label="No.">{{ $angkut->firstItem() + $loop->index }}</td>
                        <td data-label="Tanggal"><strong>{{ $item->tanggal?->format('d M Y') ?? '-' }}</strong></td>
                        <td data-label="Pengepul">
                            <strong>{{ $item->pengepul?->nama ?? 'Pengepul tidak ditemukan' }}</strong>
                            <small>ID Mitra: #{{ $item->id_pengepul }}</small>
                        </td>
                        <td data-label="Kendaraan">
                            <strong>{{ $item->kendaraan?->nama ?? 'Kendaraan tidak ditemukan' }}</strong>
                            <small>{{ $item->kendaraan?->nomor_polisi ?? '-' }}</small>
                        </td>
                        <td data-label="Sopir">{{ $item->sopir ?? '-' }}</td>
                        <td data-label="Muatan"><strong>{{ number_format((float) $item->muatan_kg, 2, ',', '.') }} kg</strong></td>
                        <td data-label="Status">
                            @if($item->status === 'selesai')
                                <span class="status success">Selesai</span>
                            @elseif($item->status === 'di jalan')
                                <span class="status pending">Di Jalan</span>
                            @else
                                <span class="status" style="background:#eef2ff;border:1px solid #c7d2fe;color:#4338ca;">Dijadwalkan</span>
                            @endif
                        </td>
                        <td data-label="Aksi" class="td-actions">
                            <div class="action-group">
                                <a href="{{ route('admin.pengangkutan.show', $item) }}" class="act-btn view" title="Detail">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
                                    <span>Detail</span>
                                </a>
                                <a href="{{ route('admin.pengangkutan.edit', $item) }}" class="act-btn edit" title="Edit">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"/></svg>
                                    <span>Edit</span>
                                </a>
                                <form action="{{ route('admin.pengangkutan.destroy', $item) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data pengangkutan ini?')" style="margin:0;display:inline-flex;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="act-btn delete" title="Hapus">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/></svg>
                                        <span>Hapus</span>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="empty-table">
                            <div style="display:inline-flex;flex-direction:column;align-items:center;gap:8px;padding:12px 0;">
                                <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="var(--green)" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" style="opacity:0.75;"><path d="M3 6h11v12H3z"/><path d="M14 10h4l3 4v4h-7z"/><circle cx="7.5" cy="18" r="2"/><circle cx="17.5" cy="18" r="2"/></svg>
                                <strong style="color:var(--ink);font-size:14px;">Belum Ada Data Pengangkutan</strong>
                                <span style="color:var(--muted);font-size:12.5px;">Data jadwal dan armada pengangkutan akan ditampilkan di sini.</span>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($angkut->hasPages())
        <div class="table-bottom">{{ $angkut->links() }}</div>
    @endif
</div>
@endsection
