@extends('layouts.admin')

@php
    $isEdit = isset($angkut) && $angkut->exists;
@endphp

@section('title', $isEdit ? 'Edit Pengangkutan' : 'Tambah Pengangkutan')
@section('breadcrumb', $isEdit ? 'Pengangkutan / Edit' : 'Pengangkutan / Tambah')

@section('content')
<div class="page-heading">
    <div>
        <div class="eyebrow">P-20 · OPERASIONAL ECOBANK</div>
        <h1>{{ $isEdit ? 'Edit Pengangkutan' : 'Tambah Pengangkutan' }}</h1>
        <p>Kelola informasi jadwal pengangkutan sampah ke pengepul.</p>
    </div>
    <div class="heading-actions">
        <a href="{{ route('admin.pengangkutan.index') }}" class="btn btn-outline">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m12 19-7-7 7-7"/><path d="M19 12H5"/></svg>
            <span>Kembali</span>
        </a>
    </div>
</div>

<div class="panel" style="max-width: 960px;">
    <div class="panel-heading" style="align-items: center; justify-content: flex-start; gap: 14px;">
        <div class="stat-icon green" style="width: 42px; height: 42px; border-radius: 14px; background: var(--green-soft); color: var(--green);">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h11v12H3z"/><path d="M14 10h4l3 4v4h-7z"/><circle cx="7.5" cy="18" r="2"/><circle cx="17.5" cy="18" r="2"/></svg>
        </div>
        <div>
            <h3>Informasi Pengangkutan</h3>
            <p>Lengkapi seluruh informasi sesuai data pengangkutan.</p>
        </div>
    </div>

    <div style="padding: 26px;">
        <form action="{{ $isEdit ? route('admin.pengangkutan.update', $angkut) : route('admin.pengangkutan.store') }}" method="POST">
            @csrf
            @if($isEdit)
                @method('PUT')
            @endif

            <div class="form-grid">
                <div class="form-field">
                    <label for="id_pengepul">Pengepul <span class="req" aria-hidden="true">*</span></label>
                    <select name="id_pengepul" id="id_pengepul" required @error('id_pengepul') aria-invalid="true" aria-describedby="err-id_pengepul" @enderror>
                        <option value="">-- Pilih Pengepul --</option>
                        @foreach($pengepul as $p)
                            <option value="{{ $p->id }}" @selected(old('id_pengepul', $angkut->id_pengepul) == $p->id)>{{ $p->nama }}</option>
                        @endforeach
                    </select>
                    @error('id_pengepul')
                    <small class="field-error" id="err-id_pengepul" role="alert">{{ $message }}</small>
                @enderror
                </div>

                <div class="form-field">
                    <label for="id_kendaraan">Kendaraan <span class="req" aria-hidden="true">*</span></label>
                    <select name="id_kendaraan" id="id_kendaraan" required @error('id_kendaraan') aria-invalid="true" aria-describedby="err-id_kendaraan" @enderror>
                        <option value="">-- Pilih Kendaraan --</option>
                        @foreach($kendaraan as $k)
                            <option value="{{ $k->id }}" @selected(old('id_kendaraan', $angkut->id_kendaraan) == $k->id) @disabled($k->status !== 'tersedia' && $angkut->id_kendaraan != $k->id)>{{ $k->nama }} - {{ $k->nomor_polisi }}{{ $k->kapasitas_kg ? ' (maks. ' . number_format((float) $k->kapasitas_kg, 0, ',', '.') . ' kg)' : '' }}{{ $k->status !== 'tersedia' ? ' (servis)' : '' }}</option>
                        @endforeach
                    </select>
                    @error('id_kendaraan')
                    <small class="field-error" id="err-id_kendaraan" role="alert">{{ $message }}</small>
                @enderror
                </div>

                <div class="form-field">
                    <label for="sopir">Nama Sopir <span class="req" aria-hidden="true">*</span></label>
                    <input type="text" name="sopir" id="sopir" value="{{ old('sopir', $angkut->sopir) }}" maxlength="255" placeholder="Masukkan nama sopir" required @error('sopir') aria-invalid="true" aria-describedby="err-sopir" @enderror>
                    @error('sopir')
                    <small class="field-error" id="err-sopir" role="alert">{{ $message }}</small>
                @enderror
                </div>

                <div class="form-field">
                    <label for="muatan_kg">Muatan Sampah (Kg) <span class="req" aria-hidden="true">*</span></label>
                    <input type="number" name="muatan_kg" id="muatan_kg" value="{{ old('muatan_kg', $angkut->muatan_kg) }}" min="0.01" step="0.01" placeholder="Contoh: 150.50" required @error('muatan_kg') aria-invalid="true" aria-describedby="err-muatan_kg" @enderror>
                    @error('muatan_kg')
                    <small class="field-error" id="err-muatan_kg" role="alert">{{ $message }}</small>
                @enderror
                </div>

                <div class="form-field">
                    <label for="tanggal">Tanggal Pengangkutan <span class="req" aria-hidden="true">*</span></label>
                    <input type="date" name="tanggal" id="tanggal" value="{{ old('tanggal', $angkut->tanggal?->format('Y-m-d')) }}" required @error('tanggal') aria-invalid="true" aria-describedby="err-tanggal" @enderror>
                    @error('tanggal')
                    <small class="field-error" id="err-tanggal" role="alert">{{ $message }}</small>
                @enderror
                </div>

                <div class="form-field">
                    <label for="status">Status Pengangkutan <span class="req" aria-hidden="true">*</span></label>
                    <select name="status" id="status" required @error('status') aria-invalid="true" aria-describedby="err-status" @enderror>
                        <option value="">-- Pilih Status --</option>
                        <option value="dijadwalkan" @selected(old('status', $angkut->status) === 'dijadwalkan')>Dijadwalkan</option>
                        <option value="di jalan" @selected(old('status', $angkut->status) === 'di jalan')>Di Jalan</option>
                        <option value="selesai" @selected(old('status', $angkut->status) === 'selesai')>Selesai</option>
                    </select>
                    @error('status')
                    <small class="field-error" id="err-status" role="alert">{{ $message }}</small>
                @enderror
                </div>
            </div>

            <div class="modal-actions">
                <a href="{{ route('admin.pengangkutan.index') }}" class="btn btn-outline">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m12 19-7-7 7-7"/><path d="M19 12H5"/></svg>
                    <span>Kembali</span>
                </a>
                <button type="submit" class="btn btn-primary">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                    <span>{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Pengangkutan' }}</span>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
