@extends('layouts.admin')
@section('title', 'Stok Opname · ' . $jenisSampah->nama_jenis)
@section('breadcrumb', 'Stok Gudang / Opname')

@section('content')
<div class="page-heading">
    <div>
        <div class="eyebrow">P-19 · STOK OPNAME</div>
        <h1>Stok Opname: {{ $jenisSampah->nama_jenis }}</h1>
        <p>Masukkan hasil penimbangan fisik di gudang. Selisih dengan stok sistem akan dicatat sebagai mutasi penyesuaian.</p>
    </div>
    <a class="btn btn-outline" href="{{ route('admin.stok.show', $jenisSampah) }}">← Kembali</a>
</div>

<div class="panel" style="padding:28px; max-width:820px;">
    <div style="background:#f8fafc; border:1px solid var(--line); border-radius:var(--radius); padding:14px 18px; margin-bottom:20px; display:flex; justify-content:space-between; gap:12px; flex-wrap:wrap;">
        <div><small style="font-size:10.5px; color:#64748b; font-weight:700;">STOK MENURUT SISTEM</small><strong id="stokSistem" data-nilai="{{ $stokSistem }}" style="font-size:20px; display:block;">{{ number_format($stokSistem, 2, ',', '.') }} kg</strong></div>
        <div style="text-align:right;"><small style="font-size:10.5px; color:#64748b; font-weight:700;">PERKIRAAN SELISIH</small><strong id="selisih" style="font-size:20px; display:block; color:#64748b;">—</strong></div>
    </div>

    <form method="POST" action="{{ route('admin.stok.opname.update', $jenisSampah) }}">
        @csrf
        @method('PUT')
        <div class="form-grid">
            <label class="form-field">
                Stok Fisik Hasil Timbang (kg) <span style="color:#ef4444;">*</span>
                <input type="number" id="stokFisik" name="stok_fisik" value="{{ old('stok_fisik') }}" step="0.01" min="0" max="99999.99" required placeholder="Contoh: 48.75">
                @error('stok_fisik')<small style="color:#ef4444; font-size:11px;">{{ $message }}</small>@enderror
            </label>

            <label class="form-field">
                Tanggal Opname <span style="color:#ef4444;">*</span>
                <input type="date" name="tanggal" value="{{ old('tanggal', now()->toDateString()) }}" max="{{ now()->toDateString() }}" required>
                @error('tanggal')<small style="color:#ef4444; font-size:11px;">{{ $message }}</small>@enderror
            </label>

            <label class="form-field full">
                Alasan / Keterangan <span style="color:#ef4444;">*</span>
                <textarea name="alasan" required maxlength="255" placeholder="Contoh: Opname akhir bulan, susut karena kadar air berkurang">{{ old('alasan') }}</textarea>
                @error('alasan')<small style="color:#ef4444; font-size:11px;">{{ $message }}</small>@enderror
            </label>
        </div>

        <div class="modal-actions">
            <a class="btn btn-outline" href="{{ route('admin.stok.show', $jenisSampah) }}">Batal</a>
            <button class="btn btn-primary" type="submit">Simpan Hasil Opname</button>
        </div>
    </form>
</div>

<script>
(function () {
    const input = document.getElementById('stokFisik');
    const out = document.getElementById('selisih');
    const sistem = parseFloat(document.getElementById('stokSistem').dataset.nilai) || 0;
    function hitung() {
        if (input.value === '') { out.textContent = '—'; out.style.color = '#64748b'; return; }
        const d = Math.round((parseFloat(input.value) - sistem) * 100) / 100;
        out.textContent = (d > 0 ? '+' : d < 0 ? '−' : '±') + Math.abs(d).toLocaleString('id-ID', {minimumFractionDigits: 2}) + ' kg';
        out.style.color = d > 0 ? '#166534' : d < 0 ? '#b91c1c' : '#64748b';
    }
    input.addEventListener('input', hitung);
    hitung();
})();
</script>
@endsection