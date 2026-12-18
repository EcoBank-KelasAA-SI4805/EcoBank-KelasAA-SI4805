@extends('layouts.admin')
@section('title', 'Katalog Reward')
@section('breadcrumb', 'Katalog Reward')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/gracia_p11_p12.css') }}?v={{ file_exists(public_path('css/gracia_p11_p12.css')) ? filemtime(public_path('css/gracia_p11_p12.css')) : '1' }}">
@endpush

@section('content')
<div class="page-heading">
    <div>
        <h1>Katalog Reward</h1>
        <p>Daftar hadiah dan produk daur ulang yang tersedia untuk ditukar dengan poin EcoBank.</p>
    </div>
</div>

<div class="panel" style="margin-bottom:18px;">
    <div class="data-toolbar">
        <div>
            <h3>Pilihan Reward Aktif</h3>
            <p>{{ $rewards->total() }} produk tersedia di katalog</p>
        </div>
        <form class="toolbar-actions" method="GET" action="{{ route('rewards.public') }}">
            <input class="data-search" type="search" name="q" value="{{ $q }}" placeholder="Cari nama atau deskripsi reward...">
            <select name="ketersediaan" class="toolbar-select" aria-label="Filter ketersediaan stok">
                <option value="">Semua Ketersediaan</option>
                <option value="tersedia" @selected($ketersediaan === 'tersedia')>Stok Tersedia</option>
            </select>
            <button class="btn btn-outline" type="submit">Cari</button>
            @if($q || $ketersediaan)
                <a class="btn btn-outline" href="{{ route('rewards.public') }}">Reset</a>
            @endif
        </form>
    </div>
</div>

@if($rewards->count())
    <div class="reward-catalog-grid">
        @foreach($rewards as $item)
            <article class="reward-catalog-card">
                <div class="reward-card-top">
                    <span class="reward-points-pill">{{ number_format($item->poin_harga, 0, ',', '.') }} Poin</span>
                    @if($item->stok > 0)
                        <span class="status success">Stok: {{ $item->stok }}</span>
                    @else
                        <span class="status inactive">Stok Habis</span>
                    @endif
                </div>
                <h3>{{ $item->nama_reward }}</h3>
                <p>{{ $item->deskripsi ? Str::limit($item->deskripsi, 110) : 'Dapat ditukarkan langsung di lokasi bank sampah saat jam operasional.' }}</p>
                <div class="reward-card-footer">
                    <a class="btn btn-outline" href="{{ route('rewards.public.show', $item) }}">Lihat Detail</a>
                </div>
            </article>
        @endforeach
    </div>

    @if($rewards->hasPages())
        <div class="panel" style="margin-top:16px;">
            <div class="table-bottom">
                {{ $rewards->links() }}
            </div>
        </div>
    @endif
@else
    <div class="panel" style="padding:36px 20px;text-align:center;">
        <p style="margin:0;color:#64748b;font-size:13px;">Belum ada reward aktif yang sesuai dengan pencarian Anda.</p>
    </div>
@endif
@endsection
