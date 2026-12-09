@extends('layouts.admin')
@section('title', $reward->nama_reward . ' · Katalog Reward')
@section('breadcrumb', 'Katalog Reward / Detail')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/gracia_p11_p12.css') }}?v={{ file_exists(public_path('css/gracia_p11_p12.css')) ? filemtime(public_path('css/gracia_p11_p12.css')) : '1' }}">
@endpush

@section('content')
<div class="page-heading">
    <div>
        <h1>{{ $reward->nama_reward }}</h1>
        <p>Detail poin penukaran dan ketersediaan stok hadiah di EcoBank.</p>
    </div>
    <a class="btn btn-outline" href="{{ route('rewards.public') }}">← Kembali ke Katalog</a>
</div>

<div class="panel" style="max-width:780px;">
    <div class="detail-grid">
        <div class="detail-item">
            <small>NAMA REWARD</small>
            <strong>{{ $reward->nama_reward }}</strong>
        </div>
        <div class="detail-item">
            <small>POIN DIBUTUHKAN</small>
            <strong style="color:#16865b;">{{ number_format($reward->poin_harga, 0, ',', '.') }} poin</strong>
        </div>
        <div class="detail-item">
            <small>STOK TERSEDIA</small>
            @if($reward->stok > 0)
                <strong style="color:#065f46;">{{ $reward->stok }} unit</strong>
            @else
                <strong style="color:#be123c;">Habis</strong>
            @endif
        </div>
        <div class="detail-item">
            <small>STATUS PENUKARAN</small>
            <span class="status {{ $reward->stok > 0 ? 'success' : 'inactive' }}" style="margin-top:4px;display:inline-flex;">
                {{ $reward->stok > 0 ? 'Tersedia untuk Ditukar' : 'Stok Sedang Kosong' }}
            </span>
        </div>
        <div class="detail-item detail-full">
            <small>DESKRIPSI REWARD</small>
            <p>{{ $reward->deskripsi ?: 'Silakan hubungi petugas bank sampah untuk informasi lebih lanjut terkait penukaran reward ini.' }}</p>
        </div>
    </div>
</div>
@endsection
