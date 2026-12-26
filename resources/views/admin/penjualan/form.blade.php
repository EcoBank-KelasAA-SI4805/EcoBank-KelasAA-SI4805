@extends('layouts.admin')

@section('title', ($isEdit ? 'Edit' : 'Catat') . ' Penjualan ke Pengepul')
@section('breadcrumb', 'Penjualan ke Pengepul / ' . ($isEdit ? 'Edit' : 'Tambah'))

@section('content')
<style>
    .form-wrap { max-width: 780px; margin: 0 auto; }
    .form-card { background: #ffffff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 28px; box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04); }
    .field-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
    .field { display: flex; flex-direction: column; gap: 6px; margin-bottom: 16px; }
    .field label { font-size: 12px; font-weight: 700; color: #1e293b; }
    .field input, .field select, .field textarea { width: 100%; border: 1px solid #cbd5e1; border-radius: 8px; padding: 10px 12px; font-size: 13px; color: #0f172a; background: #ffffff; font-family: inherit; }
    .field small.err { color: #e11d48; font-size: 12px; font-weight: 600; }
    .preview-box { background: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 10px; padding: 14px 18px; margin-bottom: 18px; display: flex; justify-content: space-between; align-items: center; }
    @media (max-width: 640px) { .field-grid { grid-template-columns: 1fr; } }
</style>

<div class="page-heading" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
    <div>
        <div style="color: #16865b; font-weight: 700; letter-spacing: 1.2px; font-size: 12px; margin-bottom: 4px;">P-17 · TRANSAKSI PENJUALAN</div>
        <h1 style="font: 800 24px/1.3 'Manrope', sans-serif; color: #0f172a; margin: 0;">{{ $isEdit ? 'Edit Penjualan ke Pengepul' : 'Catat Penjualan ke Pengepul' }}</h1>
    </div>
    <a class="btn btn-outline" href="{{ $isEdit ? route('admin.penjualan.show', $penjualan) : route('admin.penjualan.index') }}">Kembali</a>
</div>

<div class="form-wrap">
    <div class="form-card">
        <form method="POST" action="{{ $isEdit ? route('admin.penjualan.update', $penjualan) : route('admin.penjualan.store') }}">
            @csrf
            @if($isEdit)
                @method('PUT')
            @endif

            <div class="field-grid">
                <div class="field">
                    <label>Pengepul <span class="req" aria-hidden="true">*</span></label>
                    <select name="pengepul_id" required @error('pengepul_id') aria-invalid="true" aria-describedby="err-pengepul_id" @enderror>
                        <option value="">-- Pilih Pengepul --</option>
                        @foreach($daftarPengepul as $p)
                            <option value="{{ $p->id }}" {{ (string) old('pengepul_id', $penjualan->pengepul_id) === (string) $p->id ? 'selected' : '' }}>
                                {{ $p->nama }}
                            </option>
                        @endforeach
                    </select>
                    @error('pengepul_id')
                    <small class="field-error" id="err-pengepul_id" role="alert">{{ $message }}</small>
                @enderror
                </div>

                <div class="field">
                    <label>Tanggal Penjualan <span class="req" aria-hidden="true">*</span></label>
                    <input type="date" name="tanggal_penjualan" value="{{ old('tanggal_penjualan', $penjualan->tanggal_penjualan?->format('Y-m-d') ?? now()->format('Y-m-d')) }}" required @error('tanggal_penjualan') aria-invalid="true" aria-describedby="err-tanggal_penjualan" @enderror>
                    @error('tanggal_penjualan')
                    <small class="field-error" id="err-tanggal_penjualan" role="alert">{{ $message }}</small>
                @enderror
                </div>
            </div>

            <div class="field">
                <label>Jenis Sampah (Stok Gudang Tersedia) <span class="req" aria-hidden="true">*</span></label>
                <select name="jenis_sampah_id" id="jenis_sampah_id" required @error('jenis_sampah_id') aria-invalid="true" aria-describedby="err-jenis_sampah_id" @enderror>
                    <option value="">-- Pilih Jenis Sampah --</option>
                    @foreach($daftarJenisSampah as $j)
                        <option value="{{ $j->id }}" data-harga="{{ $j->harga_per_kg }}" data-stok="{{ $stokMap[$j->id] ?? 0 }}" {{ (string) old('jenis_sampah_id', $penjualan->jenis_sampah_id) === (string) $j->id ? 'selected' : '' }}>
                            {{ $j->nama_jenis }} (Stok: {{ number_format((float) ($stokMap[$j->id] ?? 0), 2, ',', '.') }} kg)
                        </option>
                    @endforeach
                </select>
                @error('jenis_sampah_id')
                    <small class="field-error" id="err-jenis_sampah_id" role="alert">{{ $message }}</small>
                @enderror
            </div>

            <div class="field-grid">
                <div class="field">
                    <label>Berat Terjual (kg) <span class="req" aria-hidden="true">*</span></label>
                    <input type="number" step="0.01" min="0.01" name="berat_kg" id="berat_kg" value="{{ old('berat_kg', $penjualan->berat_kg) }}" placeholder="Contoh: 12.5" required @error('berat_kg') aria-invalid="true" aria-describedby="err-berat_kg" @enderror>
                    @error('berat_kg')
                    <small class="field-error" id="err-berat_kg" role="alert">{{ $message }}</small>
                @enderror
                </div>

                <div class="field">
                    <label>Harga Jual per kg (Rp) <span class="req" aria-hidden="true">*</span></label>
                    <input type="number" step="1" min="1" name="harga_jual_per_kg" id="harga_jual_per_kg" value="{{ old('harga_jual_per_kg', $penjualan->harga_jual_per_kg) }}" placeholder="Contoh: 4500" required @error('harga_jual_per_kg') aria-invalid="true" aria-describedby="err-harga_jual_per_kg" @enderror>
                    @error('harga_jual_per_kg')
                    <small class="field-error" id="err-harga_jual_per_kg" role="alert">{{ $message }}</small>
                @enderror
                </div>
            </div>

            <div class="preview-box">
                <span style="font-size: 12px; font-weight: 700; color: #166534;">Estimasi Total Pendapatan</span>
                <strong id="preview_total" style="font: 800 20px 'Manrope', sans-serif; color: #16865b;">
                    Rp&nbsp;{{ number_format((float) old('berat_kg', $penjualan->berat_kg ?? 0) * (float) old('harga_jual_per_kg', $penjualan->harga_jual_per_kg ?? 0), 0, ',', '.') }}
                </strong>
            </div>

            <div class="field">
                <label>Catatan (Opsional)</label>
                <textarea name="catatan" rows="3" maxlength="500" placeholder="Keterangan tambahan transaksi..." @error('catatan') aria-invalid="true" aria-describedby="err-catatan" @enderror>{{ old('catatan', $penjualan->catatan) }}</textarea>
                @error('catatan')
                    <small class="field-error" id="err-catatan" role="alert">{{ $message }}</small>
                @enderror
            </div>

            <div style="display: flex; justify-content: flex-end; gap: 10px; padding-top: 16px; border-top: 1px solid #e2e8f0;">
                <a class="btn btn-outline" href="{{ route('admin.penjualan.index') }}">Batal</a>
                <button class="btn btn-primary" type="submit">{{ $isEdit ? 'Simpan Perubahan' : 'Simpan' }}</button>
            </div>
        </form>
    </div>
</div>

<script>
    (function () {
        const beratEl = document.getElementById('berat_kg');
        const hargaEl = document.getElementById('harga_jual_per_kg');
        const previewEl = document.getElementById('preview_total');
        function updateTotal() {
            const b = parseFloat(beratEl.value) || 0;
            const h = parseFloat(hargaEl.value) || 0;
            const total = Math.round(b * h);
            previewEl.textContent = 'Rp ' + total.toLocaleString('id-ID');
        }
        beratEl.addEventListener('input', updateTotal);
        hargaEl.addEventListener('input', updateTotal);
    })();
</script>
@endsection
