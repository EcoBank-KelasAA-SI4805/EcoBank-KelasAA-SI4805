@extends('layouts.admin')
@section('title', 'Rekap Pencairan per Metode')
@section('breadcrumb', 'Metode Penarikan / Rekap')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/gracia_p11_p12.css') }}?v={{ file_exists(public_path('css/gracia_p11_p12.css')) ? filemtime(public_path('css/gracia_p11_p12.css')) : '1' }}">
@endpush

@section('content')
<div class="page-heading">
    <div>
        <h1>Rekap Pencairan per Metode</h1>
        <p>Ringkasan volume transaksi dan nominal saldo yang telah dicairkan pada masing-masing jalur penarikan.</p>
    </div>
    <div class="heading-actions">
        <a class="btn btn-outline" href="{{ route('admin.metode-penarikan.index') }}">← Daftar Metode</a>
        <a class="btn btn-outline" href="{{ route('admin.metode-penarikan.cetak') }}">Cetak Rekap</a>
        <a class="btn btn-primary" href="{{ route('admin.penarikan-saldo.index') }}">Lihat Penarikan Saldo</a>
    </div>
</div>

<div class="reward-stats-grid">
    <div class="mini-stat reward-stat-card">
        <div class="stat-icon green">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2v20"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
        </div>
        <div>
            <small>TOTAL SALDO DICAIRKAN</small>
            <strong>Rp {{ number_format($totalDicairkan, 0, ',', '.') }}</strong>
        </div>
    </div>
    <div class="mini-stat reward-stat-card">
        <div class="stat-icon blue">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="m9 12 2 2 4-4"/></svg>
        </div>
        <div>
            <small>TRANSAKSI SELESAI</small>
            <strong>{{ $totalTransaksiSelesai }} <span>transaksi</span></strong>
        </div>
    </div>
</div>

<div class="panel">
    <div class="data-toolbar">
        <div>
            <h3>Distribusi Pencairan per Jalur</h3>
            <p>{{ $rekapList->count() }} metode penarikan tercatat</p>
        </div>
    </div>

    <div class="table-scroll">
        <table>
            <thead>
                <tr>
                    <th>METODE PENARIKAN</th>
                    <th>KATEGORI</th>
                    <th>STATUS</th>
                    <th>TOTAL PENGAJUAN</th>
                    <th>MENUNGGU</th>
                    <th>SELESAI</th>
                    <th class="align-right">NOMINAL DICAIRKAN</th>
                </tr>
            </thead>
            <tbody>
                @forelse($rekapList as $item)
                    <tr>
                        <td>
                            <a href="{{ route('admin.metode-penarikan.show', $item) }}" style="color:#0f172a;font-weight:700;text-decoration:none;">
                                {{ $item->nama_metode }}
                            </a>
                        </td>
                        <td>
                            <span class="kategori-pill {{ $item->kategoriClass() }}">
                                {{ $item->kategoriLabel() }}
                            </span>
                        </td>
                        <td>
                            <span class="status {{ $item->status_aktif ? 'success' : 'inactive' }}">
                                {{ $item->status_aktif ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td>{{ $item->total_pengajuan }}</td>
                        <td>{{ $item->jumlah_diajukan }}</td>
                        <td>{{ $item->jumlah_selesai }}</td>
                        <td class="align-right"><strong>Rp {{ number_format((float) ($item->nominal_dicairkan ?? 0), 0, ',', '.') }}</strong></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="empty-table">Belum ada data metode penarikan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
