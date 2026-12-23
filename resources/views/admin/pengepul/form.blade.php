@extends('layouts.admin')
@section('title', $isEdit ? 'Edit Pengepul' : 'Tambah Pengepul')
@section('breadcrumb','Pengepul')
@section('content')
<div class="page-heading"><div><div class="eyebrow">DATA MASTER · ECOBANK</div><h1>{{ $isEdit ? 'Edit Pengepul' : 'Tambah Pengepul' }}</h1><p>Lengkapi informasi di bawah ini.</p></div><a class="btn btn-outline" href="{{ route('admin.pengepul.index') }}">← Kembali</a></div>
<div class="panel" style="padding:28px;max-width:820px"><form method="POST" action="{{ $isEdit ? route('admin.pengepul.update',$pengepul) : route('admin.pengepul.store') }}">@csrf @if($isEdit) @method('PUT') @endif<div class="form-grid"><label class="form-field">
                <span class="field-title">Nama Pengepul</span>
                <input name="nama" value="{{ old('nama',$pengepul->nama) }}" required autocomplete="name" @error('nama') aria-invalid="true" aria-describedby="err-nama" @enderror>@error('nama')
                    <small class="field-error" id="err-nama" role="alert">{{ $message }}</small>
                @enderror</label><label class="form-field">
                <span class="field-title">Kontak / Nomor Telepon</span>
                <input name="kontak" value="{{ old('kontak',$pengepul->kontak) }}" required @error('kontak') aria-invalid="true" aria-describedby="err-kontak" @enderror>@error('kontak')
                    <small class="field-error" id="err-kontak" role="alert">{{ $message }}</small>
                @enderror</label><label class="form-field full">
                <span class="field-title">Alamat</span>
                <textarea name="alamat" required autocomplete="street-address" @error('alamat') aria-invalid="true" aria-describedby="err-alamat" @enderror>{{ old('alamat',$pengepul->alamat) }}</textarea>@error('alamat')
                    <small class="field-error" id="err-alamat" role="alert">{{ $message }}</small>
                @enderror</label><label class="form-field full">
                <span class="field-title">Jenis Sampah yang Dibeli</span>
                <textarea name="jenis_dibeli" required @error('jenis_dibeli') aria-invalid="true" aria-describedby="err-jenis_dibeli" @enderror>{{ old('jenis_dibeli',$pengepul->jenis_dibeli) }}</textarea>@error('jenis_dibeli')
                    <small class="field-error" id="err-jenis_dibeli" role="alert">{{ $message }}</small>
                @enderror</label></div><div class="modal-actions"><a class="btn btn-outline" href="{{ route('admin.pengepul.index') }}">Batal</a><button class="btn btn-primary">{{ $isEdit ? 'Simpan Perubahan' : 'Tambah Data' }}</button></div></form></div>
@endsection
