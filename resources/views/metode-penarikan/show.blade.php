@extends('layouts.admin')
@section('title', $metode->nama_metode . ' · Metode Penarikan')
@section('breadcrumb', 'Metode Penarikan / Detail')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/gracia_p11_p12.css') }}?v={{ file_exists(public_path('css/gracia_p11_p12.css')) ? filemtime(public_path('css/gracia_p11_p12.css')) : '1' }}">
@endpush

@section('content')
<div class="page-heading">
    <div>
        <h1>{{ $metode->nama_metode }}</h1>
        <p>Ketentuan batas minimal dan petunjuk pencairan saldo melalui jalur ini.</p>
    </div>
    <div class="heading-actions">
        <a class="btn btn-outline" href="{{ route('metode-penarikan.public') }}">← Kembali</a>
        <a class="btn btn-primary" href="{{ route('penarikan-saldo.public.create') }}">Ajukan Penarikan</a>
    </div>
</div>

<div class="panel" style="max-width:780px;">
    <div class="detail-grid">
        <div class="detail-item">
            <small>NAMA METODE</small>
            <strong>{{ $metode->nama_metode }}</strong>
        </div>
        <div class="detail-item">
            <small>KATEGORI JALUR</small>
            <div>
                <span class="kategori-pill {{ $metode->kategoriClass() }}" style="margin-top:4px;">
                    {{ $metode->kategoriLabel() }}
                </span>
            </div>
        </div>
        <div class="detail-item">
            <small>MINIMAL PENARIKAN</small>
            <strong style="color:#16865b;">Rp {{ number_format($metode->minimal_tarik, 0, ',', '.') }}</strong>
        </div>
        <div class="detail-item">
            <small>STATUS LAYANAN</small>
            <span class="status success" style="margin-top:4px;display:inline-flex;">Aktif &amp; Tersedia</span>
        </div>
        <div class="detail-item detail-full">
            <small>PETUNJUK PENCAIRAN</small>
            <p>{{ $metode->deskripsi ?: 'Hubungi petugas kasir atau admin bank sampah untuk proses pencairan saldo.' }}</p>
        </div>
    </div>
</div>
@endsection
