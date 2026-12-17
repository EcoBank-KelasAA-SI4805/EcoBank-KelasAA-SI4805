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
                Tipe Mutasi <span style="color:#ef4444;">*</span>
                <select name="tipe" required>
                    <option value="masuk" @selected(old('tipe', $pilihTipe) === 'masuk')>Stok Masuk (+)</option>
                    <option value="keluar" @selected(old('tipe', $pilihTipe) === 'keluar')>Stok Keluar (−)</option>
                </select>
                @error('tipe')<small style="color:#ef4444; font-size:11px;">{{ $message }}</small>@enderror
            </label>

            <label class="form-field">
                Jenis Sampah <span style="color:#ef4444;">*</span>
                <select name="jenis_sampah_id" required>
                    <option value="">— Pilih jenis sampah —</option>
                    @foreach($jenisOptions as $j)
                        <option value="{{ $j->id }}" @selected(old('jenis_sampah_id', $pilihJenis) == $j->id)>
                            {{ $j->nama_jenis }} (stok {{ number_format($stokMap[$j->id] ?? 0, 2, ',', '.') }} kg){{ $j->status_aktif ? '' : ' · nonaktif' }}
                        </option>
                    @endforeach
                </select>
                @error('jenis_sampah_id')<small style="color:#ef4444; font-size:11px;">{{ $message }}</small>@enderror
            </label>

            <label class="form-field">
                Berat (kg) <span style="color:#ef4444;">*</span>
                <input type="number" name="berat" value="{{ old('berat') }}" step="0.01" min="0.01" max="99999.99" required placeholder="Contoh: 12.50">
                @error('berat')<small style="color:#ef4444; font-size:11px;">{{ $message }}</small>@enderror
            </label>

            <label class="form-field">
                Tanggal <span style="color:#ef4444;">*</span>
                <input type="date" name="tanggal" value="{{ old('tanggal', now()->toDateString()) }}" max="{{ now()->toDateString() }}" required>
                @error('tanggal')<small style="color:#ef4444; font-size:11px;">{{ $message }}</small>@enderror
            </label>

            <label class="form-field full">
                Alasan <span style="color:#ef4444;">*</span>
                <textarea name="alasan" required maxlength="255" placeholder="Contoh: Dijual ke pengepul CV Sumber Rejeki">{{ old('alasan') }}</textarea>
                @error('alasan')<small style="color:#ef4444; font-size:11px;">{{ $message }}</small>@enderror
            </label>
        </div>

        <div class="modal-actions">
            <a class="btn btn-outline" href="{{ route('admin.stok.index') }}">Batal</a>
            <button class="btn btn-primary" type="submit">Simpan Catatan Stok</button>
        </div>
    </form>
</div>
@endsection