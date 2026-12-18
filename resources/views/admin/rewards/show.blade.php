@extends('layouts.admin')
@section('title', 'Detail Reward')
@section('breadcrumb', 'Katalog Reward / Detail')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/gracia_p11_p12.css') }}?v={{ file_exists(public_path('css/gracia_p11_p12.css')) ? filemtime(public_path('css/gracia_p11_p12.css')) : '1' }}">
@endpush

@section('content')
<div class="page-heading">
    <div>
        <h1>{{ $reward->nama_reward }}</h1>
        <p>Informasi detail reward dan pengelolaan stok penukaran nasabah.</p>
    </div>
    <div class="heading-actions">
        <a class="btn btn-outline" href="{{ route('admin.rewards.index') }}">← Daftar</a>
        <a class="btn btn-primary" href="{{ route('admin.rewards.edit', $reward) }}">Edit Reward</a>
    </div>
</div>

<div class="panel">
    <div class="detail-grid">
        <div class="detail-item">
            <small>NAMA REWARD</small>
            <strong>{{ $reward->nama_reward }}</strong>
        </div>
        <div class="detail-item">
            <small>STATUS</small>
            <span class="status {{ $reward->status_aktif ? 'success' : 'inactive' }}" style="margin-top:4px;display:inline-flex;">
                {{ $reward->status_aktif ? 'Aktif' : 'Nonaktif' }}
            </span>
        </div>
        <div class="detail-item">
            <small>POIN DIBUTUHKAN</small>
            <strong>{{ number_format($reward->poin_harga, 0, ',', '.') }} poin</strong>
        </div>
        <div class="detail-item">
            <small>SISA STOK</small>
            @if($reward->stok > 0)
                <strong style="color:#065f46;">{{ $reward->stok }} unit</strong>
            @else
                <strong style="color:#be123c;">Habis</strong>
            @endif
        </div>
        <div class="detail-item detail-full">
            <small>DESKRIPSI</small>
            <p>{{ $reward->deskripsi ?: 'Tidak ada deskripsi tambahan.' }}</p>
        </div>
        <div class="detail-item">
            <small>DITAMBAHKAN PADA</small>
            <strong>{{ $reward->created_at?->format('d M Y, H:i') }} WIB</strong>
        </div>
        <div class="detail-item">
            <small>TERAKHIR DIPERBARUI</small>
            <strong>{{ $reward->updated_at?->format('d M Y, H:i') }} WIB</strong>
        </div>
    </div>
</div>

<div class="panel quick-action-panel">
    <div class="quick-action-row">
        <div>
            <h3>Tambah Stok Cepat</h3>
            <p>Tambahkan unit stok baru tanpa perlu membuka form edit lengkap.</p>
        </div>
        <form class="quick-stock-form" method="POST" action="{{ route('admin.rewards.tambah-stok', $reward) }}">
            @csrf
            @method('PATCH')
            <div class="quick-stock-inputs">
                <input type="number" name="jumlah_stok" value="{{ old('jumlah_stok', 5) }}" min="1" max="10000" required aria-label="Jumlah stok tambahan">
                <button class="btn btn-primary" type="submit">＋ Tambah Stok</button>
            </div>
            @error('jumlah_stok')
                <small class="field-error">{{ $message }}</small>
            @enderror
        </form>
    </div>

    <div class="quick-danger-row">
        <form method="POST" action="{{ route('admin.rewards.status', $reward) }}">
            @csrf
            @method('PATCH')
            <button class="btn btn-outline" type="submit">
                {{ $reward->status_aktif ? 'Nonaktifkan Reward' : 'Aktifkan Reward' }}
            </button>
        </form>
        <form method="POST" action="{{ route('admin.rewards.destroy', $reward) }}"
              data-gracia-confirm="Hapus reward {{ $reward->nama_reward }}?">
            @csrf
            @method('DELETE')
            <button class="btn btn-danger" type="submit">Hapus Reward</button>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/gracia_p11_p12.js') }}?v={{ file_exists(public_path('js/gracia_p11_p12.js')) ? filemtime(public_path('js/gracia_p11_p12.js')) : '1' }}"></script>
@endpush
