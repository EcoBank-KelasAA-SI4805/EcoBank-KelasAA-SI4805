@extends('layouts.admin')
@section('title','Jenis Sampah')
@section('breadcrumb','Jenis Sampah')
@section('content')
<div class="page-heading">
    <div>
        <div class="eyebrow">P-03 · KATALOG JENIS SAMPAH</div>
        <h1>Jenis Sampah</h1>
        <p>Kelola jenis sampah yang diterima bank sampah beserta harganya.</p>
    </div>
    <a class="btn btn-primary" href="{{ route('admin.jenis-sampah.create') }}">
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
        <span>Tambah Jenis</span>
    </a>
</div>
@if(session('success'))<div class="flash success">{{ session('success') }}</div>@endif
@if(session('error'))<div class="flash error">{{ session('error') }}</div>@endif
<div class="panel">
    <div class="data-toolbar">
        <div><h3>Daftar jenis sampah</h3><p>{{ $jenis->total() }} jenis terdaftar</p></div>
        <form class="toolbar-actions" method="GET">
            <input class="data-search" type="search" name="q" value="{{ $q }}" placeholder="Cari nama atau kategori...">
            <select name="status"><option value="">Semua status</option><option value="aktif" @selected($status==='aktif')>Aktif</option><option value="nonaktif" @selected($status==='nonaktif')>Nonaktif</option></select>
            <button class="btn btn-outline">Cari</button>
            @if($q || $status)<a class="btn btn-outline" href="{{ route('admin.jenis-sampah.index') }}">Reset</a>@endif
        </form>
    </div>
    <div class="table-scroll"><table class="table-responsive-cards">
        <thead><tr><th>NAMA JENIS</th><th>KATEGORI</th><th>HARGA / SATUAN</th><th>STATUS</th><th class="align-right">AKSI</th></tr></thead>
        <tbody>
        @forelse($jenis as $item)
        <tr>
            <td data-label="Nama Jenis"><strong>{{ $item->nama_jenis }}</strong></td>
            <td data-label="Kategori">{{ $item->kategori }}</td>
            <td data-label="Harga / Satuan"><strong>Rp&nbsp;{{ number_format($item->harga_per_kg,0,',','.') }}</strong> / {{ $item->satuan }}</td>
            <td data-label="Status"><span class="status {{ $item->status_aktif ? 'success' : 'inactive' }}">{{ $item->status_aktif ? 'Aktif' : 'Nonaktif' }}</span></td>
            <td data-label="Aksi" class="td-actions">
                <div class="action-group">
                    <a class="act-btn view" href="{{ route('admin.jenis-sampah.show',$item) }}" title="Detail">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
                        <span>Detail</span>
                    </a>
                    <a class="act-btn edit" href="{{ route('admin.jenis-sampah.edit',$item) }}" title="Edit">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"/></svg>
                        <span>Edit</span>
                    </a>
                    <a class="act-btn view" href="{{ route('admin.harga.edit',$item) }}" title="Ubah Harga">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M16 8h-6a2 2 0 1 0 0 4h4a2 2 0 1 1 0 4H8"/><path d="M12 18V6"/></svg>
                        <span>Harga</span>
                    </a>
                    <form method="POST" action="{{ route('admin.jenis-sampah.status',$item) }}" style="margin:0;display:inline-flex;">@csrf @method('PATCH')<button class="act-btn {{ $item->status_aktif ? 'status-deactivate' : 'status-activate' }}" type="submit">@if($item->status_aktif)<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="4.93" y1="4.93" x2="19.07" y2="19.07"/></svg><span>Nonaktifkan</span>@else<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg><span>Aktifkan</span>@endif</button></form>
                    <form method="POST" action="{{ route('admin.jenis-sampah.destroy',$item) }}" onsubmit="return confirm('Hapus jenis {{ addslashes($item->nama_jenis) }}?')" style="margin:0;display:inline-flex;">@csrf @method('DELETE')<button class="act-btn delete" type="submit" title="Hapus"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/></svg><span>Hapus</span></button></form>
                </div>
            </td>
        </tr>
        @empty
        <tr><td colspan="5" class="empty-table">
                            <div class="empty-state-box">
                                <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect width="18" height="18" x="3" y="3" rx="2"/><path d="M3 9h18"/><path d="M9 21V9"/></svg>
                                <p>Belum ada jenis sampah atau data tidak ditemukan.</p>
                                <a class="btn btn-primary btn-sm" href="{{ route('admin.jenis-sampah.create') }}">+ Tambah Data</a>
                            </div>
                        </td></tr>
        @endforelse
        </tbody>
    </table></div>
    <div class="table-bottom">{{ $jenis->links() }}</div>
</div>
@endsection
