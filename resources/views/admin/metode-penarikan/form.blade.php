@extends('layouts.admin')
@section('title', $isEdit ? 'Edit Metode Penarikan' : 'Tambah Metode Penarikan')
@section('breadcrumb', $isEdit ? 'Metode Penarikan / Edit' : 'Metode Penarikan / Tambah')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/gracia_p11_p12.css') }}?v={{ file_exists(public_path('css/gracia_p11_p12.css')) ? filemtime(public_path('css/gracia_p11_p12.css')) : '1' }}">
@endpush

@section('content')
<div class="page-heading">
    <div>
        <h1>{{ $isEdit ? 'Edit Metode Penarikan' : 'Tambah Metode Penarikan' }}</h1>
        <p>{{ $isEdit ? 'Perbarui informasi jalur penarikan atau status keaktifannya.' : 'Masukkan jalur penarikan baru untuk pencairan saldo tabungan nasabah.' }}</p>
    </div>
    <a class="btn btn-outline" href="{{ $isEdit ? route('admin.metode-penarikan.show', $metode) : route('admin.metode-penarikan.index') }}">← Kembali</a>
</div>

<div class="panel" style="padding:22px;max-width:850px">
    <form method="POST" action="{{ $isEdit ? route('admin.metode-penarikan.update', $metode) : route('admin.metode-penarikan.store') }}">
        @csrf
        @if($isEdit)
            @method('PUT')
        @endif

        <div class="form-grid">
            <label class="form-field full">
                <span class="field-title">Nama metode penarikan <span class="req" aria-hidden="true">*</span></span>
                <input name="nama_metode" value="{{ old('nama_metode', $metode->nama_metode) }}" required maxlength="100" placeholder="Contoh: Tunai Kasir Drop Point, Transfer Bank BCA, atau GoPay / OVO" @error('nama_metode') aria-invalid="true" aria-describedby="err-nama_metode" @enderror>
                @error('nama_metode')
                    <small class="field-error" id="err-nama_metode" role="alert">{{ $message }}</small>
                @enderror
            </label>

            <label class="form-field">
                <span class="field-title">Kategori jalur <span class="req" aria-hidden="true">*</span></span>
                <select name="kategori" required @error('kategori') aria-invalid="true" aria-describedby="err-kategori" @enderror>
                    <option value="">-- Pilih Kategori --</option>
                    <option value="tunai" @selected(old('kategori', $metode->kategori) === 'tunai')>Kasir Tunai (Pencairan di Loket)</option>
                    <option value="transfer" @selected(old('kategori', $metode->kategori) === 'transfer')>Transfer Bank (BCA, Mandiri, BRI, dll)</option>
                    <option value="ewallet" @selected(old('kategori', $metode->kategori) === 'ewallet')>E-Wallet (GoPay, OVO, Dana, dll)</option>
                </select>
                @error('kategori')
                    <small class="field-error" id="err-kategori" role="alert">{{ $message }}</small>
                @enderror
            </label>

            <label class="form-field">
                <span class="field-title">Minimal penarikan (Rp) <span class="req" aria-hidden="true">*</span></span>
                <input type="number" name="minimal_tarik" value="{{ old('minimal_tarik', $metode->minimal_tarik !== null ? (int) $metode->minimal_tarik : 10000) }}" required min="0" placeholder="Contoh: 10000" @error('minimal_tarik') aria-invalid="true" aria-describedby="err-minimal_tarik" @enderror>
                @error('minimal_tarik')
                    <small class="field-error" id="err-minimal_tarik" role="alert">{{ $message }}</small>
                @enderror
            </label>

            <label class="form-field">
                <span class="field-title">Status metode</span>
                <select name="status_aktif" @error('status_aktif') aria-invalid="true" aria-describedby="err-status_aktif" @enderror>
                    <option value="1" @selected((int) old('status_aktif', $metode->status_aktif ?? 1) === 1)>Aktif (Dapat dipilih nasabah)</option>
                    <option value="0" @selected((int) old('status_aktif', $metode->status_aktif ?? 1) === 0)>Nonaktif (Disembunyikan)</option>
                </select>
                @error('status_aktif')
                    <small class="field-error" id="err-status_aktif" role="alert">{{ $message }}</small>
                @enderror
            </label>

            <label class="form-field full">
                <span class="field-title">Deskripsi / Petunjuk Penarikan</span>
                <textarea name="deskripsi" maxlength="500" placeholder="Contoh: Jam operasional kasir, estimasi transfer 1x24 jam, atau ketentuan penarikan..." @error('deskripsi') aria-invalid="true" aria-describedby="err-deskripsi" @enderror>{{ old('deskripsi', $metode->deskripsi) }}</textarea>
                @error('deskripsi')
                    <small class="field-error" id="err-deskripsi" role="alert">{{ $message }}</small>
                @enderror
            </label>
        </div>

        <div class="modal-actions">
            <a class="btn btn-outline" href="{{ $isEdit ? route('admin.metode-penarikan.show', $metode) : route('admin.metode-penarikan.index') }}">Batal</a>
            <button class="btn btn-primary" type="submit">{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Metode' }}</button>
        </div>
    </form>
</div>
@endsection
