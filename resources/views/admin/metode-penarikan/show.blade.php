@extends('layouts.admin')
@section('title', 'Detail Metode Penarikan')
@section('breadcrumb', 'Metode Penarikan / Detail')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/gracia_p11_p12.css') }}">
@endpush

@section('content')
<div class="page-heading">
    <div>
        <h1>{{ $metode->nama_metode }}</h1>
        <p>Detail informasi jalur pencairan saldo nasabah.</p>
    </div>
    <div class="heading-actions">
        <a class="btn btn-outline" href="{{ route('admin.metode-penarikan.index') }}">← Daftar</a>
        <a class="btn btn-primary" href="{{ route('admin.metode-penarikan.edit', $metode) }}">Edit Metode</a>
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
            <small>Nama Metode</small>
            <strong>{{ $metode->nama_metode }}</strong>
        </div>
        <div class="detail-item">
            <small>Status</small>
            <span class="status {{ $metode->status_aktif ? 'success' : 'inactive' }}" style="margin-top:4px;display:inline-flex;">
                {{ $metode->status_aktif ? 'Aktif' : 'Nonaktif' }}
            </span>
        </div>
        <div class="detail-item">
            <small>Kategori</small>
            <strong>
                @if($metode->kategori === 'transfer') Transfer Bank
                @elseif($metode->kategori === 'ewallet') E-Wallet
                @else Kasir Tunai
                @endif
            </strong>
        </div>
        <div class="detail-item">
            <small>Minimal Penarikan</small>
            <strong>Rp {{ number_format($metode->minimal_tarik, 0, ',', '.') }}</strong>
        </div>
        <div class="detail-item detail-full">
            <small>Deskripsi / Petunjuk</small>
            <p>{{ $metode->deskripsi ?: 'Tidak ada petunjuk khusus.' }}</p>
        </div>
        <div class="detail-item">
            <small>Ditambahkan</small>
            <strong>{{ $metode->created_at?->format('d M Y, H:i') }} WIB</strong>
        </div>
        <div class="detail-item">
            <small>Terakhir Diperbarui</small>
            <strong>{{ $metode->updated_at?->format('d M Y, H:i') }} WIB</strong>
        </div>
    </div>
</div>
@endsection
