@extends('layouts.admin')
@section('title', 'Riwayat Mutasi Stok')
@section('breadcrumb', 'Stok Gudang / Riwayat Mutasi')

@section('content')
<div class="page-heading">
    <div>
        <div class="eyebrow">P-19 · RIWAYAT MUTASI STOK</div>
        <h1>Riwayat Mutasi Stok</h1>
        <p>Seluruh catatan stok masuk, keluar, dan penyesuaian opname di gudang.</p>
    </div>
    <div class="heading-actions">
        <a class="btn btn-outline" href="{{ route('admin.stok.index') }}">← Stok per Jenis</a>
        <a class="btn btn-primary" href="{{ route('admin.stok.create') }}">Catat Stok</a>
    </div>
</div>

<div class="panel">
    <div class="data-toolbar">
        <div>
            <h3>Daftar Mutasi</h3>
            <p>{{ $mutasi->total() }} catatan ditemukan</p>
        </div>
        <form class="toolbar-actions" method="GET" action="{{ route('admin.stok.riwayat') }}" style="flex-wrap:wrap;">
            <select name="jenis_sampah_id" class="data-search" style="width:170px;">
                <option value="">Semua Jenis</option>
                @foreach($jenisOptions as $j)
                    <option value="{{ $j->id }}" @selected(($filter['jenis_sampah_id'] ?? null) == $j->id)>{{ $j->nama_jenis }}</option>
                @endforeach
            </select>
            <select name="tipe" class="data-search" style="width:170px;">
                <option value="">Semua Tipe</option>
                @foreach(\App\Models\MutasiStok::TIPE as $val => $label)
                    <option value="{{ $val }}" @selected(($filter['tipe'] ?? null) === $val)>{{ $label }}</option>
                @endforeach
            </select>
            <input class="data-search" type="date" name="dari" value="{{ $filter['dari'] ?? '' }}" title="Dari tanggal" style="width:150px;">
            <input class="data-search" type="date" name="sampai" value="{{ $filter['sampai'] ?? '' }}" title="Sampai tanggal" style="width:150px;">
            <button class="btn btn-outline" type="submit">Filter</button>
            @if(array_filter($filter))
                <a class="btn btn-outline" href="{{ route('admin.stok.riwayat') }}">Reset</a>
            @endif
        </form>
    </div>

    @include('admin.stok._tabel-mutasi', ['mutasi' => $mutasi, 'tampilJenis' => true])

    <div class="table-bottom">
        <div>Menampilkan {{ $mutasi->count() }} dari {{ $mutasi->total() }} catatan</div>
        <div>{{ $mutasi->links() }}</div>
    </div>
</div>
@endsection