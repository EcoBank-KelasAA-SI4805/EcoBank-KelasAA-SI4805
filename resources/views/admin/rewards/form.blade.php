@extends('layouts.admin')
@section('title', $isEdit ? 'Edit Reward' : 'Tambah Reward')
@section('breadcrumb', $isEdit ? 'Katalog Reward / Edit' : 'Katalog Reward / Tambah')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/gracia_p11_p12.css') }}?v={{ file_exists(public_path('css/gracia_p11_p12.css')) ? filemtime(public_path('css/gracia_p11_p12.css')) : '1' }}">
@endpush

@section('content')
<div class="page-heading">
    <div>
        <h1>{{ $isEdit ? 'Edit Reward' : 'Tambah Reward Baru' }}</h1>
        <p>{{ $isEdit ? 'Perbarui informasi produk reward, poin penukaran, atau jumlah stok.' : 'Masukkan item reward baru ke dalam katalog penukaran poin nasabah.' }}</p>
    </div>
    <a class="btn btn-outline" href="{{ $isEdit ? route('admin.rewards.show', $reward) : route('admin.rewards.index') }}">← Kembali</a>
</div>

<div class="panel" style="padding:22px;max-width:850px">
    <form method="POST" action="{{ $isEdit ? route('admin.rewards.update', $reward) : route('admin.rewards.store') }}">
        @csrf
        @if($isEdit)
            @method('PUT')
        @endif

        <div class="form-grid">
            <label class="form-field full">
                <span class="field-title">Nama reward <span class="req" aria-hidden="true">*</span></span>
                <input name="nama_reward" value="{{ old('nama_reward', $reward->nama_reward) }}" required maxlength="100" placeholder="Contoh: Totebag Daur Ulang Kanvas" @error('nama_reward') aria-invalid="true" aria-describedby="err-nama_reward" @enderror>
                @error('nama_reward')
                    <small class="field-error" id="err-nama_reward" role="alert">{{ $message }}</small>
                @enderror
            </label>

            <label class="form-field">
                <span class="field-title">Poin dibutuhkan <span class="req" aria-hidden="true">*</span></span>
                <input type="number" name="poin_harga" value="{{ old('poin_harga', $reward->poin_harga) }}" required min="1" placeholder="Contoh: 150" @error('poin_harga') aria-invalid="true" aria-describedby="err-poin_harga" @enderror>
                @error('poin_harga')
                    <small class="field-error" id="err-poin_harga" role="alert">{{ $message }}</small>
                @enderror
            </label>

            <label class="form-field">
                <span class="field-title">Jumlah stok <span class="req" aria-hidden="true">*</span></span>
                <input type="number" name="stok" value="{{ old('stok', $reward->stok ?? 0) }}" required min="0" placeholder="Contoh: 25" @error('stok') aria-invalid="true" aria-describedby="err-stok" @enderror>
                @error('stok')
                    <small class="field-error" id="err-stok" role="alert">{{ $message }}</small>
                @enderror
            </label>

            <label class="form-field">
                <span class="field-title">Status reward</span>
                <select name="status_aktif" @error('status_aktif') aria-invalid="true" aria-describedby="err-status_aktif" @enderror>
                    <option value="1" @selected((int) old('status_aktif', $reward->status_aktif ?? 1) === 1)>Aktif (Ditampilkan ke nasabah)</option>
                    <option value="0" @selected((int) old('status_aktif', $reward->status_aktif ?? 1) === 0)>Nonaktif (Disembunyikan)</option>
                </select>
                @error('status_aktif')
                    <small class="field-error" id="err-status_aktif" role="alert">{{ $message }}</small>
                @enderror
            </label>

            <label class="form-field full">
                <span class="field-title">Deskripsi reward</span>
                <textarea name="deskripsi" maxlength="500" placeholder="Keterangan bahan, manfaat, atau syarat penukaran reward..." @error('deskripsi') aria-invalid="true" aria-describedby="err-deskripsi" @enderror>{{ old('deskripsi', $reward->deskripsi) }}</textarea>
                @error('deskripsi')
                    <small class="field-error" id="err-deskripsi" role="alert">{{ $message }}</small>
                @enderror
            </label>
        </div>

        <div class="modal-actions">
            <a class="btn btn-outline" href="{{ $isEdit ? route('admin.rewards.show', $reward) : route('admin.rewards.index') }}">Batal</a>
            <button class="btn btn-primary" type="submit">{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Reward' }}</button>
        </div>
    </form>
</div>
@endsection
