@extends('layouts.admin')
@section('title', 'Metode Penarikan Saldo')
@section('breadcrumb', 'Metode Penarikan')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/gracia_p11_p12.css') }}?v={{ file_exists(public_path('css/gracia_p11_p12.css')) ? filemtime(public_path('css/gracia_p11_p12.css')) : '1' }}">
@endpush

@section('content')
<div class="page-heading">
    <div>
        <h1>Metode Penarikan Saldo</h1>
        <p>Daftar jalur pencairan saldo tabungan EcoBank yang tersedia beserta batas minimal penarikan.</p>
    </div>
</div>

<div class="panel" style="margin-bottom:18px;">
    <div class="data-toolbar">
        <div>
            <h3>Jalur Pencairan Tersedia</h3>
            <p>{{ $metodeList->count() }} metode aktif</p>
        </div>
        <form class="toolbar-actions" method="GET" action="{{ route('metode-penarikan.public') }}">
            <select name="kategori" class="toolbar-select" aria-label="Filter kategori metode">
                <option value="">Semua Kategori</option>
                <option value="tunai" @selected($kategori === 'tunai')>Kasir Tunai</option>
                <option value="transfer" @selected($kategori === 'transfer')>Transfer Bank</option>
                <option value="ewallet" @selected($kategori === 'ewallet')>E-Wallet</option>
            </select>
            <button class="btn btn-outline" type="submit">Filter</button>
            @if($kategori)
                <a class="btn btn-outline" href="{{ route('metode-penarikan.public') }}">Reset</a>
            @endif
        </form>
    </div>
</div>

@if($metodeList->count())
    <div class="reward-catalog-grid">
        @foreach($metodeList as $item)
            <article class="reward-catalog-card">
                <div class="reward-card-top">
                    <span class="kategori-pill {{ $item->kategoriClass() }}">{{ $item->kategoriLabel() }}</span>
                    <span class="status success">Aktif</span>
                </div>
                <h3>{{ $item->nama_metode }}</h3>
                <div class="metode-min-box">
                    <small>MINIMAL PENARIKAN</small>
                    <strong>Rp {{ number_format($item->minimal_tarik, 0, ',', '.') }}</strong>
                </div>
                <p>{{ $item->deskripsi ?: 'Hubungi petugas kasir atau admin bank sampah saat mengajukan pencairan saldo.' }}</p>
                <div class="reward-card-footer" style="display:flex;gap:8px;flex-wrap:wrap;">
                    <a class="btn btn-outline" href="{{ route('metode-penarikan.public.show', $item) }}">Lihat Detail</a>
                    <a class="btn btn-primary" href="{{ route('penarikan-saldo.public.create') }}">Ajukan Tarik</a>
                </div>
            </article>
        @endforeach
    </div>
@else
    <div class="panel" style="padding:36px 20px;text-align:center;">
        <p style="margin:0;color:#64748b;font-size:13px;">Belum ada metode penarikan aktif untuk kategori yang dipilih.</p>
    </div>
@endif
@endsection
