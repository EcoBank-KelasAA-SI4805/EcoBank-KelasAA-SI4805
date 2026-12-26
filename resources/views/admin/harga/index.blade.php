@extends('layouts.admin')
@section('title','Daftar Harga Sampah')
@section('breadcrumb','Daftar Harga')
@section('content')
<div class="page-heading"><div><div class="eyebrow">P-03 · HARGA SAMPAH</div><h1>Daftar Harga Sampah</h1><p>Harga per kilogram terbaru untuk jenis sampah yang diterima.</p></div></div>
<div class="panel">
    <div class="data-toolbar">
        <div><h3>Harga terbaru</h3><p>{{ $jenis->count() }} jenis aktif</p></div>
        <form class="toolbar-actions search-inline-form" method="GET">
            <input class="data-search" type="search" name="q" value="{{ $q }}" placeholder="Cari jenis sampah...">
            <button class="btn btn-outline">Cari</button>
            @if($q)<a class="btn btn-outline" href="{{ route('admin.harga.index') }}">Reset</a>@endif
        </form>
    </div>
    <div class="table-scroll"><table class="table-responsive-cards">
        <thead><tr><th>JENIS SAMPAH</th><th>KATEGORI</th><th>HARGA / SATUAN</th><th>DIPERBARUI</th></tr></thead>
        <tbody>
        @forelse($jenis as $item)
        <tr>
            <td data-label="Jenis Sampah"><strong>{{ $item->nama_jenis }}</strong></td>
            <td data-label="Kategori">{{ $item->kategori }}</td>
            <td data-label="Harga / Satuan"><strong>Rp&nbsp;{{ number_format($item->harga_per_kg,0,',','.') }}</strong> / {{ $item->satuan }}</td>
            <td data-label="Diperbarui">{{ $item->harga_diperbarui_pada ? \Illuminate\Support\Carbon::parse($item->harga_diperbarui_pada)->format('d M Y') : $item->created_at?->format('d M Y') }}</td>
        </tr>
        @empty
        <tr><td colspan="4" class="empty-table">
                            <div class="empty-state-box">
                                <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect width="18" height="18" x="3" y="3" rx="2"/><path d="M3 9h18"/><path d="M9 21V9"/></svg>
                                <p>Jenis sampah tidak ditemukan.</p>
                            </div>
                        </td></tr>
        @endforelse
        </tbody>
    </table></div>
</div>
@endsection
