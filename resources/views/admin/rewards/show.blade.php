@extends('layouts.admin')
@section('title', 'Detail Reward')
@section('breadcrumb', 'Katalog Reward / Detail')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/gracia_p11_p12.css') }}">
@endpush

@section('content')
<div class="page-heading">
    <div>
        <h1>{{ $reward->nama_reward }}</h1>
        <p>Detail informasi reward dan stok penukaran.</p>
    </div>
    <div class="heading-actions">
        <a class="btn btn-outline" href="{{ route('admin.rewards.index') }}">← Daftar</a>
        <a class="btn btn-primary" href="{{ route('admin.rewards.edit', $reward) }}">Edit Reward</a>
    </div>
</div>

@if(session('success'))
    <div class="flash success">{{ session('success') }}</div>
@endif
@if(session('error'))
    <div class="flash error">{{ session('error') }}</div>
@endif

<div class="panel">
    <div class="detail-grid">
        <div class="detail-item">
            <small>Nama Reward</small>
            <strong>{{ $reward->nama_reward }}</strong>
        </div>
        <div class="detail-item">
            <small>Status</small>
            <span class="status {{ $reward->status_aktif ? 'success' : 'inactive' }}" style="margin-top:4px;display:inline-flex;">
                {{ $reward->status_aktif ? 'Aktif' : 'Nonaktif' }}
            </span>
        </div>
        <div class="detail-item">
            <small>Poin Dibutuhkan</small>
            <strong>{{ number_format($reward->poin_harga, 0, ',', '.') }} poin</strong>
        </div>
        <div class="detail-item">
            <small>Sisa Stok</small>
            @if($reward->stok > 0)
                <strong style="color:#065f46;">{{ $reward->stok }} unit</strong>
            @else
                <strong style="color:#be123c;">Habis</strong>
            @endif
        </div>
        <div class="detail-item detail-full">
            <small>Deskripsi</small>
            <p>{{ $reward->deskripsi ?: 'Tidak ada deskripsi tambahan.' }}</p>
        </div>
        <div class="detail-item">
            <small>Ditambahkan</small>
            <strong>{{ $reward->created_at?->format('d M Y, H:i') }} WIB</strong>
        </div>
        <div class="detail-item">
            <small>Terakhir Diperbarui</small>
            <strong>{{ $reward->updated_at?->format('d M Y, H:i') }} WIB</strong>
        </div>
    </div>
</div>
@endsection
