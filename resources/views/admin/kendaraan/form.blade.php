@extends('layouts.admin')
@section('title', $isEdit ? 'Edit Kendaraan Pengangkut' : 'Tambah Kendaraan Pengangkut')
@section('breadcrumb','Kendaraan Pengangkut')
@section('content')
<div class="page-heading"><div><div class="eyebrow">DATA MASTER · ECOBANK</div><h1>{{ $isEdit ? 'Edit Kendaraan Pengangkut' : 'Tambah Kendaraan Pengangkut' }}</h1><p>Lengkapi informasi di bawah ini.</p></div><a class="btn btn-outline" href="{{ route('admin.kendaraan.index') }}">← Kembali</a></div>
<div class="panel" style="padding:28px;max-width:820px"><form method="POST" action="{{ $isEdit ? route('admin.kendaraan.update',$kendaraan) : route('admin.kendaraan.store') }}">@csrf @if($isEdit) @method('PUT') @endif<div class="form-grid"><label class="form-field">
                <span class="field-title">Nama Kendaraan</span>
                <input name="nama" value="{{ old('nama',$kendaraan->nama) }}" required autocomplete="name" @error('nama') aria-invalid="true" aria-describedby="err-nama" @enderror>@error('nama')
                    <small class="field-error" id="err-nama" role="alert">{{ $message }}</small>
                @enderror</label><label class="form-field">
                <span class="field-title">Nomor Polisi</span>
                <input name="nomor_polisi" value="{{ old('nomor_polisi',$kendaraan->nomor_polisi) }}" required @error('nomor_polisi') aria-invalid="true" aria-describedby="err-nomor_polisi" @enderror>@error('nomor_polisi')
                    <small class="field-error" id="err-nomor_polisi" role="alert">{{ $message }}</small>
                @enderror</label><label class="form-field">
                <span class="field-title">Jenis Kendaraan</span>
                <input name="jenis" value="{{ old('jenis',$kendaraan->jenis) }}" required @error('jenis') aria-invalid="true" aria-describedby="err-jenis" @enderror>@error('jenis')
                    <small class="field-error" id="err-jenis" role="alert">{{ $message }}</small>
                @enderror</label><label class="form-field">
                <span class="field-title">Kapasitas (kg)</span>
                <input type="number" name="kapasitas_kg" value="{{ old('kapasitas_kg',$kendaraan->kapasitas_kg) }}" min="0.01" step="0.01" placeholder="Contoh: 1500" @error('kapasitas_kg') aria-invalid="true" aria-describedby="err-kapasitas_kg" @enderror>@error('kapasitas_kg')
                    <small class="field-error" id="err-kapasitas_kg" role="alert">{{ $message }}</small>
                @enderror</label><label class="form-field">
                <span class="field-title">Status</span>
                <select name="status" required @error('status') aria-invalid="true" aria-describedby="err-status" @enderror><option value="tersedia" @selected(old('status',$kendaraan->status ?: 'tersedia')==='tersedia')>Tersedia</option><option value="servis" @selected(old('status',$kendaraan->status)==='servis')>Servis</option></select>@error('status')
                    <small class="field-error" id="err-status" role="alert">{{ $message }}</small>
                @enderror</label></div><div class="modal-actions"><a class="btn btn-outline" href="{{ route('admin.kendaraan.index') }}">Batal</a><button class="btn btn-primary">{{ $isEdit ? 'Simpan Perubahan' : 'Tambah Data' }}</button></div></form></div>
@endsection
