@extends('layouts.admin')
@section('title', 'Edit & Ubah Status Penarikan')
@section('breadcrumb', 'Penarikan Saldo / Edit')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/gracia_p11_p12.css') }}">
@endpush

@section('content')
<div class="page-heading">
    <div>
        <h1>Edit Penarikan #{{ $penarikanSaldo->id }}</h1>
        <p>Perbarui detail pengajuan atau ubah status penarikan saldo nasabah.</p>
    </div>
    <a class="btn btn-outline" href="{{ route('admin.penarikan-saldo.show', $penarikanSaldo) }}">← Detail</a>
</div>

<div class="panel" style="padding:22px;max-width:650px">
    <div class="detail-grid" style="margin-bottom:0;padding-bottom:0;">
        <div class="detail-item">
            <small>NASABAH</small>
            <strong>{{ $penarikanSaldo->nasabah->nama }}</strong>
        </div>
        <div class="detail-item">
            <small>SALDO NASABAH SAAT INI</small>
            <strong style="color:#15803d;">Rp&nbsp;{{ number_format($penarikanSaldo->nasabah->saldo, 0, ',', '.') }}</strong>
        </div>
        <div class="detail-item">
            <small>METODE SAAT INI</small>
            <strong>{{ $penarikanSaldo->metodePenarikan->nama_metode }}</strong>
        </div>
        <div class="detail-item">
            <small>STATUS SAAT INI</small>
            <span class="status {{ $penarikanSaldo->statusClass() }}" style="margin-top:4px;display:inline-flex;">
                {{ $penarikanSaldo->statusLabel() }}
            </span>
        </div>
    </div>

    <hr style="border:none;border-top:1px solid #e9eeeb;margin:18px 0;">

    <form method="POST" action="{{ route('admin.penarikan-saldo.update', $penarikanSaldo) }}">
        @csrf
        @method('PUT')

        <div class="form-grid">
            @if($canEditDetail)
                <label class="form-field full">
                    Metode Penarikan <span style="color:#dc2626">*</span>
                    <select name="metode_penarikan_id" required>
                        @foreach($metodeList as $metode)
                            <option value="{{ $metode->id }}" {{ (string) old('metode_penarikan_id', $penarikanSaldo->metode_penarikan_id) === (string) $metode->id ? 'selected' : '' }}>
                                {{ $metode->nama_metode }} (min. Rp&nbsp;{{ number_format($metode->minimal_tarik, 0, ',', '.') }}){{ $metode->status_aktif ? '' : ' - Nonaktif' }}
                            </option>
                        @endforeach
                    </select>
                    @error('metode_penarikan_id')
                        <small class="field-error">{{ $message }}</small>
                    @enderror
                </label>

                <label class="form-field full">
                    Nominal Penarikan (Rp) <span style="color:#dc2626">*</span>
                    <input type="number" name="jumlah" min="1" step="1" required
                           value="{{ old('jumlah', (int) $penarikanSaldo->jumlah) }}">
                    @error('jumlah')
                        <small class="field-error">{{ $message }}</small>
                    @enderror
                </label>
            @else
                <div class="form-field full" style="background:#f8fafc;border:1px solid #e2e8f0;border-radius:10px;padding:10px 12px;font-size:12px;color:#475569;">
                    Nominal (Rp&nbsp;{{ number_format($penarikanSaldo->jumlah, 0, ',', '.') }}), metode, dan status dikunci karena pengajuan sudah berstatus <strong>{{ $penarikanSaldo->statusLabel() }}</strong>.
                </div>
            @endif

            <label class="form-field full">
                Status Baru <span style="color:#dc2626">*</span>
                <select name="status" required>
                    @if($canEditDetail)
                    <option value="diajukan"  {{ old('status', $penarikanSaldo->status) === 'diajukan'  ? 'selected' : '' }}>Diajukan</option>
                    <option value="disetujui" {{ old('status', $penarikanSaldo->status) === 'disetujui' ? 'selected' : '' }}>Disetujui</option>
                    <option value="ditolak"   {{ old('status', $penarikanSaldo->status) === 'ditolak'   ? 'selected' : '' }}>Ditolak</option>
                    <option value="selesai"   {{ old('status', $penarikanSaldo->status) === 'selesai'   ? 'selected' : '' }}>Selesai (saldo nasabah akan dikurangi)</option>
                    @else
                        <option value="{{ $penarikanSaldo->status }}" selected>{{ $penarikanSaldo->statusLabel() }} (status akhir)</option>
                    @endif
                </select>
                @error('status')
                    <small class="field-error">{{ $message }}</small>
                @enderror
            </label>

            <label class="form-field full">
                Catatan Petugas
                <textarea name="catatan" maxlength="500"
                          placeholder="Alasan perubahan status atau catatan proses...">{{ old('catatan', $penarikanSaldo->catatan) }}</textarea>
                @error('catatan')
                    <small class="field-error">{{ $message }}</small>
                @enderror
            </label>
        </div>

        <div class="modal-actions">
            <a class="btn btn-outline" href="{{ route('admin.penarikan-saldo.show', $penarikanSaldo) }}">Batal</a>
            <button class="btn btn-primary" type="submit">Simpan Perubahan</button>
        </div>
    </form>
</div>
@endsection
