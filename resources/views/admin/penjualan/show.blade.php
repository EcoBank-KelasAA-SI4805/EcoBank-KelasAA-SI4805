@extends('layouts.admin')

@section('title', 'Detail Penjualan ke Pengepul')
@section('breadcrumb', 'Penjualan ke Pengepul / Detail')

@section('content')
<div class="page-heading" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; flex-wrap: wrap; gap: 12px;">
    <div>
        <div style="color: #16865b; font-weight: 700; letter-spacing: 1.2px; font-size: 12px; margin-bottom: 4px;">P-17 · DETAIL TRANSAKSI</div>
        <h1 style="font: 800 24px/1.3 'Manrope', sans-serif; color: #0f172a; margin: 0;">Detail Penjualan #{{ $penjualan->id }}</h1>
    </div>
    <div style="display: flex; gap: 8px;">
        <a class="btn btn-outline" href="{{ route('admin.penjualan.index') }}">Kembali</a>
        <a class="btn btn-primary" href="{{ route('admin.penjualan.edit', $penjualan) }}">Edit</a>
    </div>
</div>

@if(session('success'))
    <div style="margin-bottom: 18px; padding: 12px 18px; background: #ecfdf5; color: #065f46; border-radius: 9px; font-size: 12px; font-weight: 600; border-left: 4px solid #10b981;">
        {{ session('success') }}
    </div>
@endif

<div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 24px; max-width: 780px;">
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 18px; margin-bottom: 20px;">
        <div>
            <div style="font-size: 12px; color: #64748b; font-weight: 600;">Tanggal Penjualan</div>
            <div style="font-size: 14px; color: #0f172a; font-weight: 700;">{{ \Carbon\Carbon::parse($penjualan->tanggal_penjualan)->format('d M Y') }}</div>
        </div>
        <div>
            <div style="font-size: 12px; color: #64748b; font-weight: 600;">Pengepul</div>
            <div style="font-size: 14px; color: #0f172a; font-weight: 700;">{{ $penjualan->pengepul->nama ?? '—' }}</div>
        </div>
        <div>
            <div style="font-size: 12px; color: #64748b; font-weight: 600;">Jenis Sampah</div>
            <div style="font-size: 14px; color: #0f172a; font-weight: 700;">{{ $penjualan->jenisSampah->nama_jenis ?? '—' }}</div>
        </div>
        <div>
            <div style="font-size: 12px; color: #64748b; font-weight: 600;">Petugas Pencatat</div>
            <div style="font-size: 14px; color: #0f172a; font-weight: 700;">{{ $penjualan->petugas->nama ?? '—' }}</div>
        </div>
        <div>
            <div style="font-size: 12px; color: #64748b; font-weight: 600;">Berat Terjual</div>
            <div style="font-size: 14px; color: #0f172a; font-weight: 700;">{{ number_format($penjualan->berat_kg, 2, ',', '.') }} kg</div>
        </div>
        <div>
            <div style="font-size: 12px; color: #64748b; font-weight: 600;">Harga Jual per kg</div>
            <div style="font-size: 14px; color: #0f172a; font-weight: 700;">Rp&nbsp;{{ number_format($penjualan->harga_jual_per_kg, 0, ',', '.') }}</div>
        </div>
    </div>

    <div style="background: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 10px; padding: 16px 20px; display: flex; justify-content: space-between; align-items: center; margin-bottom: 18px;">
        <span style="font-size: 13px; font-weight: 700; color: #166534;">Total Pendapatan</span>
        <strong style="font: 800 22px 'Manrope', sans-serif; color: #16865b;">Rp&nbsp;{{ number_format($penjualan->total_pendapatan, 0, ',', '.') }}</strong>
    </div>

    <div>
        <div style="font-size: 12px; color: #64748b; font-weight: 600; margin-bottom: 4px;">Catatan</div>
        <div style="font-size: 13px; color: #334155; background: #f8fafc; padding: 12px; border-radius: 8px; border: 1px solid #e2e8f0;">
            {{ $penjualan->catatan ?: 'Tidak ada catatan tambahan.' }}
        </div>
    </div>
</div>
@endsection
