@extends('layouts.admin')
@section('title', 'Struk Penarikan #' . $penarikanSaldo->id)
@section('breadcrumb', 'Penarikan Saldo / Struk Bukti')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/gracia_p11_p12.css') }}?v={{ file_exists(public_path('css/gracia_p11_p12.css')) ? filemtime(public_path('css/gracia_p11_p12.css')) : '1' }}">
@endpush

@section('content')
<div class="page-heading no-print">
    <div>
        <h1>Bukti Penarikan Saldo</h1>
        <p>Pratinjau struk resmi pencairan saldo tabungan nasabah EcoBank.</p>
    </div>
    <div class="heading-actions">
        <a class="btn btn-outline" href="{{ $backUrl }}">← Kembali</a>
        <button type="button" class="btn btn-primary" onclick="window.print()">Cetak Struk</button>
    </div>
</div>

<div class="struk-card">
    <div class="struk-header">
        <div>
            <h2>EcoBank · Bank Sampah Digital</h2>
            <p>Bukti Transaksi Penarikan Saldo</p>
        </div>
        <div class="struk-ref">
            <small>NO. TRANSAKSI</small>
            <strong>#PS-{{ str_pad((string) $penarikanSaldo->id, 5, '0', STR_PAD_LEFT) }}</strong>
        </div>
    </div>

    <div class="struk-amount-box">
        <small>NOMINAL PENCAIRAN</small>
        <strong>Rp {{ number_format($penarikanSaldo->jumlah, 0, ',', '.') }}</strong>
        <span class="status {{ $penarikanSaldo->statusClass() }}">{{ $penarikanSaldo->statusLabel() }}</span>
    </div>

    <table class="struk-table">
        <tr>
            <th>Nama Nasabah</th>
            <td>{{ $penarikanSaldo->nasabah?->nama ?? '-' }}</td>
        </tr>
        <tr>
            <th>NIK</th>
            <td>{{ $penarikanSaldo->nasabah?->nik ?: '-' }}</td>
        </tr>
        <tr>
            <th>Metode Penarikan</th>
            <td>{{ $penarikanSaldo->metodePenarikan?->nama_metode ?? '-' }} ({{ $penarikanSaldo->metodePenarikan?->kategoriLabel() ?? '-' }})</td>
        </tr>
        <tr>
            <th>Tanggal Pengajuan</th>
            <td>{{ $penarikanSaldo->created_at?->format('d M Y, H:i') }} WIB</td>
        </tr>
        <tr>
            <th>Terakhir Diperbarui</th>
            <td>{{ $penarikanSaldo->updated_at?->format('d M Y, H:i') }} WIB</td>
        </tr>
        <tr>
            <th>Catatan</th>
            <td>{{ $penarikanSaldo->catatan ?: '-' }}</td>
        </tr>
    </table>

    <div class="struk-footer">
        <div>
            <small>Nasabah,</small>
            <div class="struk-sign-line">{{ $penarikanSaldo->nasabah?->nama ?? '................' }}</div>
        </div>
        <div>
            <small>Petugas Bank Sampah,</small>
            <div class="struk-sign-line">(&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;)</div>
        </div>
    </div>
</div>
@endsection
