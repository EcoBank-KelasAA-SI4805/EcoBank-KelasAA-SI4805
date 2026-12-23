@extends('layouts.admin')
@section('title', 'Detail Penarikan Saldo')
@section('breadcrumb', 'Penarikan Saldo / Detail')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/gracia_p11_p12.css') }}">
@endpush

@section('content')
<div class="page-heading">
    <div>
        <h1>Penarikan #{{ $penarikanSaldo->id }}</h1>
        <p>Detail pengajuan penarikan saldo nasabah.</p>
    </div>
    <div class="heading-actions">
        <a class="btn btn-outline" href="{{ route('admin.penarikan-saldo.index') }}">← Daftar</a>
        <a class="btn btn-outline" href="{{ route('admin.penarikan-saldo.struk', $penarikanSaldo) }}">Cetak Struk</a>
        @if($penarikanSaldo->bisaDiedit())
            <a class="btn btn-primary" href="{{ route('admin.penarikan-saldo.edit', $penarikanSaldo) }}">Edit / Ubah Status</a>
        @endif
    </div>
</div>

<div class="panel">
    <div class="detail-grid">
        <div class="detail-item">
            <small>NASABAH</small>
            <strong>
                <a href="{{ route('admin.penarikan-saldo.nasabah', $penarikanSaldo->nasabah) }}" style="color:#16865b;text-decoration:none;">
                    {{ $penarikanSaldo->nasabah->nama }} →
                </a>
            </strong>
        </div>
        <div class="detail-item">
            <small>NIK</small>
            <strong>{{ $penarikanSaldo->nasabah->nik }}</strong>
        </div>
        <div class="detail-item">
            <small>METODE PENARIKAN</small>
            <strong>{{ $penarikanSaldo->metodePenarikan->nama_metode }}</strong>
        </div>
        <div class="detail-item">
            <small>JUMLAH PENARIKAN</small>
            <strong>Rp&nbsp;{{ number_format($penarikanSaldo->jumlah, 0, ',', '.') }}</strong>
        </div>
        <div class="detail-item">
            <small>STATUS</small>
            <span class="status {{ $penarikanSaldo->statusClass() }}" style="margin-top:4px;display:inline-flex;">
                {{ $penarikanSaldo->statusLabel() }}
            </span>
        </div>
        <div class="detail-item">
            <small>SALDO NASABAH SAAT INI</small>
            <strong style="color:#15803d;">Rp&nbsp;{{ number_format($penarikanSaldo->nasabah->saldo, 0, ',', '.') }}</strong>
        </div>
        <div class="detail-item detail-full">
            <small>CATATAN PETUGAS</small>
            <p>{{ $penarikanSaldo->catatan ?: 'Tidak ada catatan.' }}</p>
        </div>
        <div class="detail-item">
            <small>TANGGAL PENGAJUAN</small>
            <strong>{{ $penarikanSaldo->created_at->format('d M Y, H:i') }} WIB</strong>
        </div>
        <div class="detail-item">
            <small>TERAKHIR DIPERBARUI</small>
            <strong>{{ $penarikanSaldo->updated_at->format('d M Y, H:i') }} WIB</strong>
        </div>
    </div>
</div>

@include('penarikan-saldo._timeline', ['penarikanSaldo' => $penarikanSaldo, 'lebar' => '100%'])

@if($penarikanSaldo->bisaDibatalkan() || $penarikanSaldo->status === 'disetujui')
<div class="aksi-detail" style="margin-top:12px;display:flex;gap:10px;flex-wrap:wrap;">
    @if($penarikanSaldo->status === 'diajukan')
        <form method="POST" action="{{ route('admin.penarikan-saldo.setujui', $penarikanSaldo) }}">
            @csrf
            @method('PATCH')
            <button class="btn btn-outline" type="submit">Setujui Pengajuan</button>
        </form>
    @endif
    @if($penarikanSaldo->bisaDiedit())
        <form method="POST" action="{{ route('admin.penarikan-saldo.selesaikan', $penarikanSaldo) }}">
            @csrf
            @method('PATCH')
            <button class="btn btn-primary" type="submit">Selesaikan &amp; Potong Saldo</button>
        </form>
    @endif
    @if($penarikanSaldo->bisaDibatalkan())
        <form method="POST" action="{{ route('admin.penarikan-saldo.destroy', $penarikanSaldo) }}"
              data-gracia-confirm="Batalkan pengajuan penarikan ini?">
            @csrf
            @method('DELETE')
            <button class="btn btn-danger" type="submit">Batalkan Pengajuan</button>
        </form>
    @endif
</div>
@endif
@endsection

@push('scripts')
<script src="{{ asset('js/gracia_p11_p12.js') }}"></script>
@endpush
