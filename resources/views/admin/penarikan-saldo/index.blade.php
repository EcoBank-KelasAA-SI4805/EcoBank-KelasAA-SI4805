@extends('layouts.admin')
@section('title', 'Penarikan Saldo')
@section('breadcrumb', 'Penarikan Saldo')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/gracia_p11_p12.css') }}?v={{ file_exists(public_path('css/gracia_p11_p12.css')) ? filemtime(public_path('css/gracia_p11_p12.css')) : '1' }}">
@endpush

@section('content')
<div class="page-heading">
    <div>
        <h1>Penarikan Saldo</h1>
        <p>Kelola pengajuan dan pencairan saldo tabungan nasabah.</p>
    </div>
    <div class="heading-actions">
        <a class="btn btn-outline" href="{{ route('admin.penarikan-saldo.analitik') }}">Analitik</a>
        <a class="btn btn-outline" href="{{ route('admin.penarikan-saldo.logs') }}">Audit Log</a>
        <a class="btn btn-outline" href="{{ route('admin.penarikan-saldo.cetak', request()->query()) }}">Cetak Laporan</a>
        <a class="btn btn-outline" href="{{ route('admin.penarikan-saldo.export-csv', request()->query()) }}">Export CSV</a>
        <a class="btn btn-primary" href="{{ route('admin.penarikan-saldo.create') }}">＋ Ajukan Penarikan</a>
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
            <strong>Rp {{ number_format($totalDicairkan, 0, ',', '.') }}</strong>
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
        <table>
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
                        <td>
                            @if($item->status === 'diajukan')
                                <input type="checkbox" class="bulk-row-check" name="ids[]" value="{{ $item->id }}" form="bulk-action-form" aria-label="Pilih pengajuan #{{ $item->id }}">
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('admin.penarikan-saldo.nasabah', $item->nasabah) }}" style="color:#0f172a;font-weight:700;text-decoration:none;">
                                {{ $item->nasabah->nama }}
                            </a>
                            <div class="table-subtext">NIK {{ $item->nasabah->nik ?: '-' }}</div>
                        </td>
                        <td>{{ $item->metodePenarikan->nama_metode }}</td>
                        <td><strong>Rp {{ number_format($item->jumlah, 0, ',', '.') }}</strong></td>
                        <td>
                            <span class="status {{ $item->statusClass() }}">{{ $item->statusLabel() }}</span>
                        </td>
                        <td style="font-size:11px;color:#84918c;">{{ $item->created_at->format('d M Y') }}</td>
                        <td>
                            <div class="row-actions">
                                <a class="action-btn" href="{{ route('admin.penarikan-saldo.show', $item) }}">Detail</a>
                                @if($item->status === 'diajukan')
                                    <form method="POST" action="{{ route('admin.penarikan-saldo.setujui', $item) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button class="action-btn activate" type="submit">Setujui</button>
                                    </form>
                                @elseif($item->status === 'disetujui')
                                    <form method="POST" action="{{ route('admin.penarikan-saldo.selesaikan', $item) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button class="action-btn activate" type="submit">Selesaikan</button>
                                    </form>
                                @endif
                                @if($item->bisaDiedit())
                                    <a class="action-btn edit" href="{{ route('admin.penarikan-saldo.edit', $item) }}">Edit</a>
                                @endif
                                @if($item->bisaDibatalkan())
                                    <form method="POST" action="{{ route('admin.penarikan-saldo.destroy', $item) }}"
                                          data-gracia-confirm="Batalkan pengajuan penarikan Rp {{ number_format($item->jumlah, 0, ',', '.') }}?">
                                        @csrf
                                        @method('DELETE')
                                        <button class="action-btn delete" type="submit">Batalkan</button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="empty-table">Belum ada pengajuan penarikan atau data tidak ditemukan.</td>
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
