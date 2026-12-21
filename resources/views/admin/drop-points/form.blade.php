@extends('layouts.admin')
@section('title', $isEdit ? 'Edit Lokasi Drop Point' : 'Tambah Lokasi Drop Point')
@section('breadcrumb', 'Drop Points / ' . ($isEdit ? 'Edit' : 'Tambah'))

@section('content')
<div class="page-heading">
    <div>
        <div class="eyebrow">
            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0"/><circle cx="12" cy="10" r="3"/></svg>
            P-02 · MANAJEMEN LOKASI SETOR
        </div>
        <h1>{{ $isEdit ? 'Edit Lokasi Drop Point' : 'Tambah Drop Point Baru' }}</h1>
        <p>{{ $isEdit ? 'Perbarui jadwal operasional, alamat pos, atau status keaktifan layanan.' : 'Daftarkan pos atau titik kumpul baru untuk pelayanan setor sampah warga.' }}</p>
    </div>
    <a class="btn btn-outline" href="{{ $isEdit ? route('admin.drop-points.show', $dropPoint) : route('admin.drop-points.index') }}">← Kembali</a>
</div>

<div class="panel" style="padding: 28px; max-width: 820px;">
    <form method="POST" action="{{ $isEdit ? route('admin.drop-points.update', $dropPoint) : route('admin.drop-points.store') }}">
        @csrf
        @if($isEdit)
            @method('PUT')
        @endif

        <div class="form-grid">
            <label class="form-field full">
                <span class="field-title">Nama Titik / Pos Drop Point <span class="req" aria-hidden="true">*</span></span>
                <input type="text" name="nama" value="{{ old('nama', $dropPoint->nama) }}" required maxlength="100" placeholder="Contoh: Drop Point Balai RW 05" autocomplete="name" @error('nama') aria-invalid="true" aria-describedby="err-nama" @enderror>
                @error('nama')
                    <small class="field-error" id="err-nama" role="alert">{{ $message }}</small>
                @enderror
            </label>

            <label class="form-field full">
                <span class="field-title">Alamat Lengkap Lokasi Pos <span class="req" aria-hidden="true">*</span></span>
                <textarea name="alamat" required maxlength="500" placeholder="Contoh: Balai Warga RW 05, Kelurahan Sukamaju" autocomplete="street-address" @error('alamat') aria-invalid="true" aria-describedby="err-alamat" @enderror>{{ old('alamat', $dropPoint->alamat) }}</textarea>
                @error('alamat')
                    <small class="field-error" id="err-alamat" role="alert">{{ $message }}</small>
                @enderror
            </label>

            <label class="form-field">
                <span class="field-title">Jadwal & Jam Buka Operasional <span class="req" aria-hidden="true">*</span></span>
                <input type="text" name="jam_buka" value="{{ old('jam_buka', $dropPoint->jam_buka) }}" required maxlength="100" placeholder="Contoh: Sabtu & Minggu: 08.00 - 12.00 WIB" @error('jam_buka') aria-invalid="true" aria-describedby="err-jam_buka" @enderror>
                @error('jam_buka')
                    <small class="field-error" id="err-jam_buka" role="alert">{{ $message }}</small>
                @enderror
            </label>

            <label class="form-field">
                <span class="field-title">Status Keaktifan Pos <span class="req" aria-hidden="true">*</span></span>
                <select name="status_aktif" required @error('status_aktif') aria-invalid="true" aria-describedby="err-status_aktif" @enderror>
                    <option value="1" @selected(old('status_aktif', (int)$dropPoint->status_aktif ?? 1) == 1)>Aktif Melayani Warga</option>
                    <option value="0" @selected(old('status_aktif', (int)$dropPoint->status_aktif ?? 1) == 0)>Nonaktif Sementara</option>
                </select>
                @error('status_aktif')
                    <small class="field-error" id="err-status_aktif" role="alert">{{ $message }}</small>
                @enderror
            </label>
        </div>

        <div class="modal-actions">
            <a class="btn btn-outline" href="{{ $isEdit ? route('admin.drop-points.show', $dropPoint) : route('admin.drop-points.index') }}">Batal</a>
            <button class="btn btn-primary" type="submit">{{ $isEdit ? 'Perbarui Lokasi Drop Point' : 'Simpan Drop Point Baru' }}</button>
        </div>
    </form>
</div>
@endsection
