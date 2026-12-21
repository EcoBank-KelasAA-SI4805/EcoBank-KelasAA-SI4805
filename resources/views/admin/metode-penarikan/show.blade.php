@extends('layouts.admin')
@section('title', 'Detail Metode Penarikan')
@section('breadcrumb', 'Metode Penarikan / Detail')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/gracia_p11_p12.css') }}?v={{ file_exists(public_path('css/gracia_p11_p12.css')) ? filemtime(public_path('css/gracia_p11_p12.css')) : '1' }}">
@endpush

@section('content')
<div class="page-heading">
    <div>
        <h1>{{ $metode->nama_metode }}</h1>
        <p>Informasi detail jalur dan ketentuan penarikan saldo nasabah.</p>
    </div>
    <div class="heading-actions">
        <a class="btn btn-outline" href="{{ route('admin.metode-penarikan.index') }}">← Daftar</a>
        <a class="btn btn-primary" href="{{ route('admin.metode-penarikan.edit', $metode) }}">Edit Metode</a>
    </div>
</div>

<div class="panel">
    <div class="detail-grid">
        <div class="detail-item">
            <small>NAMA METODE</small>
            <strong>{{ $metode->nama_metode }}</strong>
        </div>
        <div class="detail-item">
            <small>STATUS METODE</small>
            <span class="status {{ $metode->status_aktif ? 'success' : 'inactive' }}" style="margin-top:4px;display:inline-flex;">
                {{ $metode->status_aktif ? 'Aktif' : 'Nonaktif' }}
            </span>
        </div>
        <div class="detail-item">
            <small>KATEGORI</small>
            <div>
                <span class="kategori-pill {{ $metode->kategoriClass() }}" style="margin-top:4px;">
                    {{ $metode->kategoriLabel() }}
                </span>
            </div>
        </div>
        <div class="detail-item">
            <small>MINIMAL PENARIKAN</small>
            <strong>Rp&nbsp;{{ number_format($metode->minimal_tarik, 0, ',', '.') }}</strong>
        </div>
        <div class="detail-item detail-full">
            <small>PETUNJUK / DESKRIPSI</small>
            <p>{{ $metode->deskripsi ?: 'Tidak ada petunjuk khusus.' }}</p>
        </div>
        <div class="detail-item">
            <small>DITAMBAHKAN PADA</small>
            <strong>{{ $metode->created_at?->format('d M Y, H:i') }} WIB</strong>
        </div>
        <div class="detail-item">
            <small>TERAKHIR DIPERBARUI</small>
            <strong>{{ $metode->updated_at?->format('d M Y, H:i') }} WIB</strong>
        </div>
    </div>
</div>

<div class="panel quick-action-panel">
    <div class="quick-action-row">
        <div>
            <h3>Kelola Status & Data Metode</h3>
            <p>Aktifkan atau nonaktifkan jalur penarikan ini tanpa menghapus data riwayatnya.</p>
        </div>
        <div style="display:flex;gap:10px;flex-wrap:wrap;">
            <form method="POST" action="{{ route('admin.metode-penarikan.status', $metode) }}">
                @csrf
                @method('PATCH')
                <button class="btn btn-outline" type="submit">
                    {{ $metode->status_aktif ? 'Nonaktifkan Metode' : 'Aktifkan Metode' }}
                </button>
            </form>
            <form method="POST" action="{{ route('admin.metode-penarikan.destroy', $metode) }}"
                  data-gracia-confirm="Hapus metode penarikan {{ $metode->nama_metode }}?">
                @csrf
                @method('DELETE')
                <button class="btn btn-danger" type="submit">Hapus Metode</button>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/gracia_p11_p12.js') }}?v={{ file_exists(public_path('js/gracia_p11_p12.js')) ? filemtime(public_path('js/gracia_p11_p12.js')) : '1' }}"></script>
@endpush
