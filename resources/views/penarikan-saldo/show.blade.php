@extends('layouts.admin')
@section('title', 'Detail Penarikan Saldo')
@section('breadcrumb', 'Penarikan Saldo / Detail')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/gracia_p11_p12.css') }}?v={{ file_exists(public_path('css/gracia_p11_p12.css')) ? filemtime(public_path('css/gracia_p11_p12.css')) : '1' }}">
@endpush

@section('content')
<div class="page-heading">
    <div>
        <h1>Pengajuan Penarikan #{{ $penarikanSaldo->id }}</h1>
        <p>Rincian status dan metode pencairan saldo tabungan Anda.</p>
    </div>
    <div class="heading-actions">
        <a class="btn btn-outline" href="{{ route('penarikan-saldo.public') }}">← Kembali ke Riwayat</a>
        <a class="btn btn-primary" href="{{ route('penarikan-saldo.public.struk', $penarikanSaldo) }}">Cetak Struk</a>
    </div>
</div>

<div class="panel" style="max-width:780px;">
    <div class="detail-grid">
        <div class="detail-item">
            <small>METODE PENARIKAN</small>
            <strong>{{ $penarikanSaldo->metodePenarikan->nama_metode }}</strong>
        </div>
        <div class="detail-item">
            <small>STATUS PENGAJUAN</small>
            <span class="status {{ $penarikanSaldo->statusClass() }}" style="margin-top:4px;display:inline-flex;">
                {{ $penarikanSaldo->statusLabel() }}
            </span>
        </div>
        <div class="detail-item">
            <small>NOMINAL PENARIKAN</small>
            <strong style="color:#16865b;">Rp&nbsp;{{ number_format($penarikanSaldo->jumlah, 0, ',', '.') }}</strong>
        </div>
        <div class="detail-item">
            <small>SALDO ANDA SAAT INI</small>
            <strong>Rp&nbsp;{{ number_format($nasabah->saldo ?? 0, 0, ',', '.') }}</strong>
        </div>
        <div class="detail-item detail-full">
            <small>CATATAN</small>
            <p>{{ $penarikanSaldo->catatan ?: 'Tidak ada catatan tambahan.' }}</p>
        </div>
        <div class="detail-item">
            <small>DIAJUKAN PADA</small>
            <strong>{{ $penarikanSaldo->created_at->format('d M Y, H:i') }} WIB</strong>
        </div>
        <div class="detail-item">
            <small>DIPERBARUI PADA</small>
            <strong>{{ $penarikanSaldo->updated_at->format('d M Y, H:i') }} WIB</strong>
        </div>
    </div>
</div>

@include('penarikan-saldo._timeline', ['penarikanSaldo' => $penarikanSaldo])

@if($penarikanSaldo->bisaDibatalkan())
    <div style="margin-top:12px;">
        <form method="POST" action="{{ route('penarikan-saldo.public.destroy', $penarikanSaldo) }}"
              data-gracia-confirm="Batalkan pengajuan penarikan Rp&nbsp;{{ number_format($penarikanSaldo->jumlah, 0, ',', '.') }}?">
            @csrf
            @method('DELETE')
            <button class="btn btn-danger" type="submit">Batalkan Pengajuan</button>
        </form>
    </div>
@endif
@endsection

@push('scripts')
<script src="{{ asset('js/gracia_p11_p12.js') }}?v={{ file_exists(public_path('js/gracia_p11_p12.js')) ? filemtime(public_path('js/gracia_p11_p12.js')) : '1' }}"></script>
@endpush
