@extends('layouts.admin')
@section('title', 'Ajukan Penarikan Saldo')
@section('breadcrumb', 'Penarikan Saldo / Ajukan')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/gracia_p11_p12.css') }}?v={{ file_exists(public_path('css/gracia_p11_p12.css')) ? filemtime(public_path('css/gracia_p11_p12.css')) : '1' }}">
@endpush

@section('content')
<div class="page-heading">
    <div>
        <h1>Ajukan Penarikan Saldo</h1>
        <p>Pilih metode pencairan dan tentukan nominal saldo yang ingin Anda tarik.</p>
    </div>
    <a class="btn btn-outline" href="{{ route('penarikan-saldo.public') }}">← Kembali</a>
</div>

<div class="saldo-banner">
    <div>
        <small>SALDO TABUNGAN ANDA SAAT INI</small>
        <strong>Rp&nbsp;{{ number_format($nasabah->saldo ?? 0, 0, ',', '.') }}</strong>
    </div>
    <span>Saldo akan berkurang otomatis setelah petugas menyelesaikan pencairan.</span>
</div>

<div class="panel" style="padding:22px;max-width:780px">
    <form method="POST" action="{{ route('penarikan-saldo.public.store') }}">
        @csrf

        <div class="form-grid">
            <label class="form-field full">
                <span class="field-title">Metode penarikan <span class="req" aria-hidden="true">*</span></span>
                <select name="metode_penarikan_id" required @error('metode_penarikan_id') aria-invalid="true" aria-describedby="err-metode_penarikan_id" @enderror>
                    <option value="">-- Pilih Metode Penarikan --</option>
                    @foreach($metodeList as $metode)
                        <option value="{{ $metode->id }}" data-minimal="{{ (int) $metode->minimal_tarik }}" @selected(old('metode_penarikan_id') == $metode->id)>
                            {{ $metode->nama_metode }} ({{ $metode->kategoriLabel() }} · Minimal Rp&nbsp;{{ number_format($metode->minimal_tarik, 0, ',', '.') }})
                        </option>
                    @endforeach
                </select>
                @error('metode_penarikan_id')
                    <small class="field-error" id="err-metode_penarikan_id" role="alert">{{ $message }}</small>
                @enderror
            </label>

            <label class="form-field full">
                <span class="field-title">Nominal penarikan (Rp) <span class="req" aria-hidden="true">*</span></span>
                <input type="number" name="jumlah" value="{{ old('jumlah') }}" required min="1" placeholder="Contoh: 50000" @error('jumlah') aria-invalid="true" aria-describedby="err-jumlah" @enderror>
                @error('jumlah')
                    <small class="field-error" id="err-jumlah" role="alert">{{ $message }}</small>
                @enderror

                <div class="saldo-sim-box" data-saldo-simulator data-saldo-awal="{{ (float) ($nasabah->saldo ?? 0) }}">
                    <div class="saldo-sim-item">
                        <small>SALDO SAAT INI</small>
                        <strong>Rp {{ number_format($nasabah->saldo ?? 0, 0, ',', '.') }}</strong>
                    </div>
                    <div class="saldo-sim-item">
                        <small>NOMINAL PENARIKAN</small>
                        <strong data-sim-nominal>Rp 0</strong>
                    </div>
                    <div class="saldo-sim-item">
                        <small>ESTIMASI SISA SALDO</small>
                        <strong data-sim-sisa>Rp {{ number_format($nasabah->saldo ?? 0, 0, ',', '.') }}</strong>
                    </div>
                    <p class="saldo-sim-warn" data-sim-warn style="display:none;"></p>
                </div>
            </div>

            <div class="form-field full">
                <div class="saldo-sim-box" data-saldo-simulator data-saldo-awal="{{ (float) ($nasabah->saldo ?? 0) }}">
                    <div class="saldo-sim-item">
                        <small>SALDO SAAT INI</small>
                        <strong>Rp {{ number_format($nasabah->saldo ?? 0, 0, ',', '.') }}</strong>
                    </div>
                    <div class="saldo-sim-item">
                        <small>NOMINAL PENARIKAN</small>
                        <strong data-sim-nominal>Rp 0</strong>
                    </div>
                    <div class="saldo-sim-item">
                        <small>ESTIMASI SISA SALDO</small>
                        <strong data-sim-sisa>Rp {{ number_format($nasabah->saldo ?? 0, 0, ',', '.') }}</strong>
                    </div>
                    <p class="saldo-sim-warn" data-sim-warn style="display:none;"></p>
                </div>
            </div>

            <label class="form-field full">
                <span class="field-title">Catatan / Nomor rekening atau tujuan pencairan</span>
                <textarea name="catatan" maxlength="500" placeholder="Contoh: Nomor rekening / nomor e-wallet atau catatan untuk petugas..." @error('catatan') aria-invalid="true" aria-describedby="err-catatan" @enderror>{{ old('catatan') }}</textarea>
                @error('catatan')
                    <small class="field-error" id="err-catatan" role="alert">{{ $message }}</small>
                @enderror
            </label>
        </div>

        <div class="modal-actions">
            <a class="btn btn-outline" href="{{ route('penarikan-saldo.public') }}">Batal</a>
            <button class="btn btn-primary" type="submit">Kirim Pengajuan</button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/gracia_p11_p12.js') }}?v={{ file_exists(public_path('js/gracia_p11_p12.js')) ? filemtime(public_path('js/gracia_p11_p12.js')) : '1' }}"></script>
@endpush
