@extends('layouts.admin')
@section('title', 'Penarikan Saldo Saya')
@section('breadcrumb', 'Penarikan Saldo')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/gracia_p11_p12.css') }}?v={{ file_exists(public_path('css/gracia_p11_p12.css')) ? filemtime(public_path('css/gracia_p11_p12.css')) : '1' }}">
@endpush

@section('content')
<div class="page-heading">
    <div>
        <h1>Penarikan Saldo</h1>
        <p>Pantau saldo tabungan dan kelola pengajuan pencairan dana Anda.</p>
    </div>
    <div class="heading-actions">
        <a class="btn btn-outline" href="{{ route('penarikan-saldo.public.cetak-riwayat', request()->query()) }}"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/></svg><span>Cetak Riwayat</span></a>
        <a class="btn btn-primary" href="{{ route('penarikan-saldo.public.create') }}">＋ Ajukan Penarikan</a>
    </div>
</div>

<div class="reward-stats-grid">
    <div class="mini-stat reward-stat-card">
        <div class="stat-icon green">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2v20"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
        </div>
        <div>
            <small>SALDO TERSEDIA</small>
            <strong style="color:#16865b;">Rp&nbsp;{{ number_format($nasabah->saldo ?? 0, 0, ',', '.') }}</strong>
        </div>
    </div>
    <div class="mini-stat reward-stat-card">
        <div class="stat-icon orange">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
        </div>
        <div>
            <small>MENUNGGU VERIFIKASI</small>
            <strong>{{ $totalMenunggu }} <span>pengajuan</span></strong>
        </div>
    </div>
    <div class="mini-stat reward-stat-card">
        <div class="stat-icon blue">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="m9 12 2 2 4-4"/></svg>
        </div>
        <div>
            <small>TOTAL SUDAH DICAIRKAN</small>
            <strong>Rp&nbsp;{{ number_format($totalDicairkan, 0, ',', '.') }}</strong>
        </div>
    </div>
</div>

<div class="panel">
    <div class="data-toolbar">
        <div>
            <h3>Riwayat Pengajuan Saya</h3>
            <p>{{ $penarikan->total() }} pengajuan tercatat</p>
        </div>
        <form class="toolbar-actions" method="GET" action="{{ route('penarikan-saldo.public') }}">
            <select name="status" class="toolbar-select" aria-label="Filter status pengajuan">
                <option value="">Semua Status</option>
                <option value="diajukan" @selected($status === 'diajukan')>Diajukan</option>
                <option value="disetujui" @selected($status === 'disetujui')>Disetujui</option>
                <option value="ditolak" @selected($status === 'ditolak')>Ditolak</option>
                <option value="selesai" @selected($status === 'selesai')>Selesai</option>
            </select>
            <input type="date" name="dari_tanggal" value="{{ $dariTanggal ?? '' }}" class="toolbar-select" aria-label="Dari tanggal">
            <input type="date" name="sampai_tanggal" value="{{ $sampaiTanggal ?? '' }}" class="toolbar-select" aria-label="Sampai tanggal">
            <button class="btn btn-outline" type="submit">Filter</button>
            @if($status || !empty($dariTanggal) || !empty($sampaiTanggal))
                <a class="btn btn-outline" href="{{ route('penarikan-saldo.public') }}">Reset</a>
            @endif
        </form>
    </div>

    <div class="table-scroll">
        <table class="table-responsive-cards">
            <thead>
                <tr>
                    <th>TANGGAL</th>
                    <th>METODE PENARIKAN</th>
                    <th>NOMINAL</th>
                    <th>STATUS</th>
                    <th class="align-right">AKSI</th>
                </tr>
            </thead>
            <tbody>
                @forelse($penarikan as $item)
                    <tr>
                        <td data-label="Tanggal" style="font-size:12px;color:#475569;">{{ $item->created_at->format('d M Y, H:i') }}</td>
                        <td data-label="Metode">
                            <strong>{{ $item->metodePenarikan->nama_metode }}</strong>
                            @if($item->catatan)
                                <div class="table-subtext">{{ Str::limit($item->catatan, 60) }}</div>
                            @endif
                        </td>
                        <td data-label="Nominal"><strong>Rp&nbsp;{{ number_format($item->jumlah, 0, ',', '.') }}</strong></td>
                        <td data-label="Status">
                            <span class="status {{ $item->statusClass() }}">{{ $item->statusLabel() }}</span>
                        </td>
                        <td data-label="Aksi" class="td-actions">
                            <div class="row-actions">
                                <a class="action-btn" href="{{ route('penarikan-saldo.public.show', $item) }}">Detail</a>
                                @if($item->bisaDibatalkan())
                                    <form method="POST" action="{{ route('penarikan-saldo.public.destroy', $item) }}"
                                          data-gracia-confirm="Batalkan pengajuan penarikan Rp&nbsp;{{ number_format($item->jumlah, 0, ',', '.') }}?">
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
                        <td colspan="5" class="empty-table">Anda belum memiliki pengajuan penarikan saldo.</td>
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
