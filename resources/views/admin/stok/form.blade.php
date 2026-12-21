@extends('layouts.admin')
@section('title', 'Catat Stok Masuk/Keluar')
@section('breadcrumb', 'Stok Gudang / Catat Mutasi')

@section('content')
<div class="page-heading">
    <div>
        <div class="eyebrow">P-19 · CATAT MUTASI STOK</div>
        <h1>Catat Stok Masuk / Keluar</h1>
        <p>Catat perubahan stok gudang secara manual, misalnya penjualan ke pengepul, sampah rusak, atau stok titipan.</p>
    </div>
    <a class="btn btn-outline" href="{{ route('admin.stok.index') }}">← Kembali</a>
</div>

<div class="panel" style="padding:28px; max-width:820px;">
    <form method="POST" action="{{ route('admin.stok.store') }}">
        @csrf
        <div class="form-grid">
            <label class="form-field">
                <span class="field-title">Tipe Mutasi <span class="req" aria-hidden="true">*</span></span>
                <select name="tipe" required @error('tipe') aria-invalid="true" aria-describedby="err-tipe" @enderror>
                    <option value="masuk" @selected(old('tipe', $pilihTipe) === 'masuk')>Stok Masuk (+)</option>
                    <option value="keluar" @selected(old('tipe', $pilihTipe) === 'keluar')>Stok Keluar (−)</option>
                </select>
                @error('tipe')
                    <small class="field-error" id="err-tipe" role="alert">{{ $message }}</small>
                @enderror
            </label>

            <label class="form-field">
                <span class="field-title">Jenis Sampah <span class="req" aria-hidden="true">*</span></span>
                <select name="jenis_sampah_id" required @error('jenis_sampah_id') aria-invalid="true" aria-describedby="err-jenis_sampah_id" @enderror>
                    <option value="">— Pilih jenis sampah —</option>
                    @foreach($jenisOptions as $j)
                        <option value="{{ $j->id }}" @selected(old('jenis_sampah_id', $pilihJenis) == $j->id)>
                            {{ $j->nama_jenis }} (stok {{ number_format($stokMap[$j->id] ?? 0, 2, ',', '.') }} kg){{ $j->status_aktif ? '' : ' · nonaktif' }}
                        </option>
                    @endforeach
                </select>
                @error('jenis_sampah_id')
                    <small class="field-error" id="err-jenis_sampah_id" role="alert">{{ $message }}</small>
                @enderror
            </label>

            <label class="form-field">
                <span class="field-title">Berat (kg) <span class="req" aria-hidden="true">*</span></span>
                <input type="number" name="berat" value="{{ old('berat') }}" step="0.01" min="0.01" max="99999.99" required placeholder="Contoh: 12.50" @error('berat') aria-invalid="true" aria-describedby="err-berat" @enderror>
                @error('berat')
                    <small class="field-error" id="err-berat" role="alert">{{ $message }}</small>
                @enderror
            </label>

            <label class="form-field">
                <span class="field-title">Tanggal <span class="req" aria-hidden="true">*</span></span>
                <input type="date" name="tanggal" value="{{ old('tanggal', now()->toDateString()) }}" max="{{ now()->toDateString() }}" required @error('tanggal') aria-invalid="true" aria-describedby="err-tanggal" @enderror>
                @error('tanggal')
                    <small class="field-error" id="err-tanggal" role="alert">{{ $message }}</small>
                @enderror
            </label>

            <label class="form-field full">
                <span class="field-title">Alasan <span class="req" aria-hidden="true">*</span></span>
                <textarea name="alasan" required maxlength="255" placeholder="Contoh: Dijual ke pengepul CV Sumber Rejeki" @error('alasan') aria-invalid="true" aria-describedby="err-alasan" @enderror>{{ old('alasan') }}</textarea>
                @error('alasan')
                    <small class="field-error" id="err-alasan" role="alert">{{ $message }}</small>
                @enderror
            </label>
        </div>

        <div class="modal-actions">
            <a class="btn btn-outline" href="{{ route('admin.stok.index') }}">Batal</a>
            <button class="btn btn-primary" type="submit">Simpan Catatan Stok</button>
        </div>
    </form>
</div>
@endsection