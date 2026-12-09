@extends('layouts.admin')
@section('title', $isEdit ? 'Edit Metode Penarikan' : 'Tambah Metode Penarikan')
@section('breadcrumb', 'Metode Penarikan')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/gracia_p11_p12.css') }}">
@endpush

@section('content')
<div class="page-heading">
    <div>
        <h1>{{ $isEdit ? 'Edit Metode Penarikan' : 'Tambah Metode Penarikan' }}</h1>
        <p>{{ $isEdit ? 'Perbarui informasi jalur penarikan.' : 'Tambahkan jalur pencairan saldo baru.' }}</p>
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
                Nama metode <span style="color:#dc2626">*</span>
                <input name="nama_metode" value="{{ old('nama_metode', $metode->nama_metode) }}"
                       required maxlength="100" placeholder="Contoh: Transfer Bank BCA, GoPay, Kasir Tunai">
                @error('nama_metode')
                    <small class="field-error">{{ $message }}</small>
                @enderror
            </label>

            <label class="form-field">
                Kategori <span style="color:#dc2626">*</span>
                <select name="kategori" required>
                    <option value="">-- Pilih Kategori --</option>
                    <option value="tunai"    @selected(old('kategori', $metode->kategori) === 'tunai')>Kasir Tunai</option>
                    <option value="transfer" @selected(old('kategori', $metode->kategori) === 'transfer')>Transfer Bank</option>
                    <option value="ewallet"  @selected(old('kategori', $metode->kategori) === 'ewallet')>E-Wallet</option>
                </select>
                @error('kategori')
                    <small class="field-error">{{ $message }}</small>
                @enderror
            </label>

            <label class="form-field">
                Minimal penarikan (Rp) <span style="color:#dc2626">*</span>
                <input type="number" name="minimal_tarik"
                       value="{{ old('minimal_tarik', $metode->minimal_tarik ? (int)$metode->minimal_tarik : 10000) }}"
                       required min="0" step="1000" placeholder="Contoh: 10000">
                @error('minimal_tarik')
                    <small class="field-error">{{ $message }}</small>
                @enderror
            </label>

            <label class="form-field full">
                Deskripsi / Petunjuk
                <textarea name="deskripsi" maxlength="500"
                          placeholder="Contoh: estimasi transfer 1x24 jam, jam operasional kasir...">{{ old('deskripsi', $metode->deskripsi) }}</textarea>
                @error('deskripsi')
                    <small class="field-error">{{ $message }}</small>
                @enderror
            </label>

            @if($isEdit)
                <label class="form-field">
                    Status
                    <select name="status_aktif">
                        <option value="1" @selected(old('status_aktif', (int)$metode->status_aktif) == 1)>Aktif</option>
                        <option value="0" @selected(old('status_aktif', (int)$metode->status_aktif) == 0)>Nonaktif</option>
                    </select>
                </label>
            @endif
        </div>

        <div class="modal-actions">
            <a class="btn btn-outline" href="{{ $isEdit ? route('admin.metode-penarikan.show', $metode) : route('admin.metode-penarikan.index') }}">Batal</a>
            <button class="btn btn-primary" type="submit">{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Metode' }}</button>
        </div>
    </form>
</div>
@endsection
