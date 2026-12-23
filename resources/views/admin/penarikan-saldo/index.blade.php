@extends('layouts.admin')
@section('title', 'Penarikan Saldo')
@section('breadcrumb', 'Penarikan Saldo')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/gracia_p11_p12.css') }}?v={{ file_exists(public_path('css/gracia_p11_p12.css')) ? filemtime(public_path('css/gracia_p11_p12.css')) : '1' }}">
@endpush

@section('content')
<div class="page-heading">
    <div>
        <div class="eyebrow">PENARIKAN · PENCAIRAN SALDO</div>
        <h1>Penarikan Saldo</h1>
        <p>Kelola pengajuan dan pencairan saldo tabungan nasabah.</p>
    </div>
    <div class="heading-actions">
        <a class="btn btn-outline" href="{{ route('admin.penarikan-saldo.analitik') }}"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="18" x2="18" y1="20" y2="10"/><line x1="12" x2="12" y1="20" y2="4"/><line x1="6" x2="6" y1="20" y2="14"/></svg><span>Analitik</span></a>
        <a class="btn btn-outline" href="{{ route('admin.penarikan-saldo.logs') }}"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg><span>Audit Log</span></a>
        <a class="btn btn-outline" href="{{ route('admin.penarikan-saldo.cetak', request()->query()) }}"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/></svg><span>Cetak Laporan</span></a>
        <a class="btn btn-outline" href="{{ route('admin.penarikan-saldo.export-csv', request()->query()) }}">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" x2="12" y1="15" y2="3"/></svg>
            <span>Export CSV</span>
        </a>
        <a class="btn btn-primary" href="{{ route('admin.penarikan-saldo.create') }}">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            <span>Ajukan Penarikan</span>
        </a>
    </div>
</div>

<div class="reward-stats-grid">
    <div class="mini-stat reward-stat-card">
        <div class="stat-icon blue">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
        </div>
        <div>
            <small>TOTAL PENGAJUAN</small>
            <strong>{{ $totalPengajuan }} <span>transaksi</span></strong>
        </div>
    </div>
    <div class="mini-stat reward-stat-card">
        <div class="stat-icon orange">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
        </div>
        <div>
            <small>MENUNGGU PROSES</small>
            <strong>{{ $totalDiajukan }} <span>diajukan</span></strong>
        </div>
    </div>
    <div class="mini-stat reward-stat-card">
        <div class="stat-icon green">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2v20"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
        </div>
        <div>
            <small>TOTAL DICAIRKAN</small>
            <strong>Rp&nbsp;{{ number_format($totalDicairkan, 0, ',', '.') }}</strong>
        </div>
    </div>
    <div class="mini-stat reward-stat-card">
        <div class="stat-icon purple">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
        </div>
        <div>
            <small>DITOLAK</small>
            <strong>{{ $totalDitolak }} <span>pengajuan</span></strong>
        </div>
    </div>
</div>

<div class="panel">
    <div class="data-toolbar">
        <div>
            <h3>Daftar Penarikan Saldo</h3>
            <p>{{ $penarikan->total() }} pengajuan terdaftar</p>
        </div>
        <form class="toolbar-actions" method="GET" action="{{ route('admin.penarikan-saldo.index') }}">
            <input class="data-search" type="search" name="q" value="{{ $q }}" placeholder="Cari nama atau NIK nasabah...">
            <select name="status" class="toolbar-select" aria-label="Filter status pengajuan">
                <option value="">Semua Status</option>
                <option value="diajukan"  {{ $status === 'diajukan'  ? 'selected' : '' }}>Diajukan</option>
                <option value="disetujui" {{ $status === 'disetujui' ? 'selected' : '' }}>Disetujui</option>
                <option value="ditolak"   {{ $status === 'ditolak'   ? 'selected' : '' }}>Ditolak</option>
                <option value="selesai"   {{ $status === 'selesai'   ? 'selected' : '' }}>Selesai</option>
            </select>
            <input type="date" name="dari_tanggal" value="{{ $dariTanggal }}" class="toolbar-select" aria-label="Dari tanggal">
            <input type="date" name="sampai_tanggal" value="{{ $sampaiTanggal }}" class="toolbar-select" aria-label="Sampai tanggal">
            <button class="btn btn-outline" type="submit">Filter</button>
            @if($q || $status || $dariTanggal || $sampaiTanggal)
                <a class="btn btn-outline" href="{{ route('admin.penarikan-saldo.index') }}">Reset</a>
            @endif
        </form>
    </div>

    <form id="bulk-action-form" method="POST" action="{{ route('admin.penarikan-saldo.bulk') }}">
        @csrf
    </form>

    <div id="bulk-bar" class="bulk-bar" style="display:none;">
        <div class="bulk-bar-left" id="bulk-selected-count">0 pengajuan dipilih</div>
        <div class="bulk-bar-actions">
            <input type="text" name="catatan" form="bulk-action-form" class="bulk-note-input" maxlength="500" placeholder="Catatan proses massal (opsional)">
            <button type="submit" name="aksi" value="disetujui" form="bulk-action-form" class="btn btn-primary">Setujui Terpilih</button>
            <button type="submit" name="aksi" value="ditolak" form="bulk-action-form" class="btn btn-danger">Tolak Terpilih</button>
        </div>
    </div>

    <div class="table-scroll">
        <table class="table-responsive-cards tabel-penarikan">
            <thead>
                <tr>
                    <th style="width:34px;">
                        <input type="checkbox" id="bulk-check-all" aria-label="Pilih semua pengajuan diajukan">
                    </th>
                    <th>NASABAH</th>
                    <th>METODE</th>
                    <th>JUMLAH</th>
                    <th>STATUS</th>
                    <th>TANGGAL</th>
                    <th class="align-right">AKSI</th>
                </tr>
            </thead>
            <tbody>
                @forelse($penarikan as $item)
                    <tr>
                        <td data-label="Pilih">
                            @if($item->status === 'diajukan')
                                <input type="checkbox" class="bulk-row-check" name="ids[]" value="{{ $item->id }}" form="bulk-action-form" aria-label="Pilih pengajuan #{{ $item->id }}">
                            @endif
                        </td>
                        <td data-label="Nasabah">
                            <a href="{{ route('admin.penarikan-saldo.nasabah', $item->nasabah) }}" style="color:#0f172a;font-weight:700;text-decoration:none;">
                                {{ $item->nasabah->nama }}
                            </a>
                            <div class="table-subtext">NIK {{ $item->nasabah->nik ?: '-' }}</div>
                        </td>
                        <td data-label="Metode">{{ $item->metodePenarikan->nama_metode }}</td>
                        <td data-label="Jumlah"><strong>Rp&nbsp;{{ number_format($item->jumlah, 0, ',', '.') }}</strong></td>
                        <td data-label="Status">
                            <span class="status {{ $item->statusClass() }}">{{ $item->statusLabel() }}</span>
                        </td>
                        <td style="font-size:12px;color:#84918c;" data-label="Tanggal">{{ $item->created_at->format('d M Y') }}</td>
                        <td data-label="Aksi" class="td-actions">
                            <div class="action-group">
                                <a class="act-btn view" href="{{ route('admin.penarikan-saldo.show', $item) }}" title="Detail">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
                                    <span>Detail</span>
                                </a>
                                @if($item->status === 'diajukan')
                                    <form method="POST" action="{{ route('admin.penarikan-saldo.setujui', $item) }}" style="margin:0;display:inline-flex;">
                                        @csrf
                                        @method('PATCH')
                                        <button class="act-btn status-activate" type="submit" title="Setujui"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg><span>Setujui</span></button>
                                    </form>
                                @elseif($item->status === 'disetujui')
                                    <form method="POST" action="{{ route('admin.penarikan-saldo.selesaikan', $item) }}" style="margin:0;display:inline-flex;">
                                        @csrf
                                        @method('PATCH')
                                        <button class="act-btn status-activate" type="submit" title="Selesaikan"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg><span>Selesaikan</span></button>
                                    </form>
                                @endif
                                @if($item->bisaDiedit())
                                    <a class="act-btn edit" href="{{ route('admin.penarikan-saldo.edit', $item) }}" title="Edit / Ubah Status">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"/></svg>
                                        <span>Edit</span>
                                    </a>
                                @endif
                                @if($item->bisaDibatalkan())
                                    <form method="POST" action="{{ route('admin.penarikan-saldo.destroy', $item) }}"
                                          data-gracia-confirm="Batalkan pengajuan penarikan Rp&nbsp;{{ number_format($item->jumlah, 0, ',', '.') }}?" style="margin:0;display:inline-flex;">
                                        @csrf
                                        @method('DELETE')
                                        <button class="act-btn delete" type="submit" title="Batalkan">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                                            <span>Batalkan</span>
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="empty-table">
                            <div class="empty-state-box">
                                <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect width="18" height="18" x="3" y="3" rx="2"/><path d="M3 9h18"/><path d="M9 21V9"/></svg>
                                <p>Belum ada pengajuan penarikan atau data tidak ditemukan.</p>
                                <a class="btn btn-primary btn-sm" href="{{ route('admin.penarikan-saldo.create') }}">+ Tambah Data</a>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($penarikan->hasPages())
        <div class="table-bottom">
            {{ $penarikan->links() }}
        </div>
    @endif
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/gracia_p11_p12.js') }}?v={{ file_exists(public_path('js/gracia_p11_p12.js')) ? filemtime(public_path('js/gracia_p11_p12.js')) : '1' }}"></script>
@endpush
