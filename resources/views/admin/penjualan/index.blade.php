@extends('layouts.admin')

@section('title', 'Penjualan ke Pengepul · EcoBank')
@section('breadcrumb', 'Penjualan ke Pengepul')

@section('content')
<style>
    .penjualan-header { display: flex; align-items: flex-start; justify-content: space-between; gap: 16px; flex-wrap: wrap; margin-bottom: 24px; }
    .penjualan-header h1 { font: 800 26px/1.25 'Manrope', sans-serif; color: #0f172a; margin: 0 0 6px; letter-spacing: -0.5px; }
    .penjualan-header p { font-size: 13px; color: #64748b; margin: 0; max-width: 620px; line-height: 1.5; }
    .btn-create-penjualan { background: #16865b; color: #ffffff; font-weight: 600; font-size: 12px; padding: 10px 18px; border-radius: 9px; display: inline-flex; align-items: center; gap: 8px; text-decoration: none; box-shadow: 0 4px 14px rgba(22, 134, 91, 0.22); transition: all 0.2s ease; border: 1px solid #147952; white-space: nowrap; }
    .btn-create-penjualan:hover { background: #116c49; transform: translateY(-1px); color: #ffffff; }
    .kpi-grid-sales { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 16px; margin-bottom: 24px; }
    .kpi-card { background: #ffffff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 18px 20px; box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04); position: relative; overflow: hidden; }
    .kpi-top { display: flex; align-items: center; justify-content: space-between; margin-bottom: 12px; }
    .kpi-title { font-size: 12px; font-weight: 600; color: #64748b; }
    .kpi-value { font: 800 24px/1.1 'Manrope', sans-serif; color: #0f172a; margin-bottom: 6px; }
    .kpi-foot { font-size: 11px; color: #64748b; }
    .kpi-accent { position: absolute; bottom: 0; left: 0; right: 0; height: 3px; }
    .data-panel { background: #ffffff; border: 1px solid #e2e8f0; border-radius: 14px; box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04); overflow: hidden; }
    .filter-bar { padding: 16px 20px; border-bottom: 1px solid #e2e8f0; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px; }
    .filter-bar-form { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
    .filter-bar-form input, .filter-bar-form select { height: 38px; border: 1px solid #cbd5e1; border-radius: 8px; padding: 0 10px; font-size: 12px; color: #0f172a; background: #ffffff; }
    .btn-filter { height: 38px; padding: 0 14px; border: 1px solid #cbd5e1; background: #f8fafc; color: #334155; font-weight: 600; font-size: 12px; border-radius: 8px; cursor: pointer; text-decoration: none; display: inline-flex; align-items: center; gap: 6px; }
    .sales-table { width: 100%; border-collapse: collapse; }
    .sales-table thead th { background: #f8fafc; border-bottom: 1px solid #e2e8f0; padding: 12px 16px; font-size: 11px; font-weight: 700; color: #64748b; text-transform: uppercase; text-align: left; }
    .sales-table tbody td { padding: 14px 16px; border-bottom: 1px solid #f1f5f9; font-size: 12px; color: #334155; vertical-align: middle; }
    .pill-jenis { display: inline-flex; padding: 3px 9px; border-radius: 6px; font-size: 11px; font-weight: 600; background: #f0fdf4; color: #166534; border: 1px solid #bbf7d0; }
    .act-btn { display: inline-flex; align-items: center; gap: 4px; padding: 6px 10px; border-radius: 8px; font-size: 11px; font-weight: 600; text-decoration: none; border: 1px solid #e2e8f0; background: #f8fafc; color: #334155; cursor: pointer; }
    .act-btn.edit { background: #eef2ff; border-color: #e0e7ff; color: #4338ca; }
    .act-btn.delete { background: #ffffff; border-color: #fecdd3; color: #e11d48; }
    .mobile-cards { display: none; padding: 12px; gap: 12px; flex-direction: column; }
    .mobile-card { background: #ffffff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 14px; display: flex; flex-direction: column; gap: 8px; }
    @media (max-width: 767px) {
        .kpi-grid-sales { grid-template-columns: 1fr; }
        .desktop-table { display: none; }
        .mobile-cards { display: flex; }
    }
</style>

<div class="penjualan-header">
    <div>
        <div style="color: #16865b; font-weight: 700; letter-spacing: 1.2px; font-size: 11px; margin-bottom: 4px;">P-17 · TRANSAKSI PENJUALAN</div>
        <h1>Penjualan ke Pengepul</h1>
        <p>Catat transaksi penjualan sampah terkumpul ke pengepul, pantau total pendapatan, dan sesuaikan stok gudang secara otomatis.</p>
    </div>
    <div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
        <a class="act-btn" style="height: 38px; padding: 0 14px; font-size: 12px;" href="{{ route('admin.penjualan.export-csv', request()->query()) }}">Export CSV</a>
        <a class="act-btn" style="height: 38px; padding: 0 14px; font-size: 12px;" href="{{ route('admin.penjualan.cetak', request()->query()) }}" target="_blank">Cetak Laporan</a>
        <a class="btn-create-penjualan" href="{{ route('admin.penjualan.create') }}">
            <span>+ Catat Penjualan</span>
        </a>
    </div>
</div>

@if(session('success'))
    <div style="margin-bottom: 18px; padding: 12px 18px; background: #ecfdf5; color: #065f46; border-radius: 9px; font-size: 12px; font-weight: 600; border-left: 4px solid #10b981;">
        {{ session('success') }}
    </div>
@endif

<div class="kpi-grid-sales">
    <article class="kpi-card">
        <div class="kpi-top"><span class="kpi-title">Total Pendapatan</span></div>
        <div class="kpi-value" style="color: #16865b;">Rp {{ number_format($totalPendapatan ?? 0, 0, ',', '.') }}</div>
        <div class="kpi-foot">{{ !empty($isFiltered) ? 'Sesuai filter aktif' : 'Akumulasi pendapatan penjualan' }}</div>
        <div class="kpi-accent" style="background: #16865b;"></div>
    </article>

    <article class="kpi-card">
        <div class="kpi-top"><span class="kpi-title">Total Berat Terjual</span></div>
        <div class="kpi-value">{{ number_format($totalBerat ?? 0, 2, ',', '.') }} <small style="font-size: 12px; color: #64748b;">kg</small></div>
        <div class="kpi-foot">{{ !empty($isFiltered) ? 'Sesuai filter aktif' : 'Total sampah terjual ke pengepul' }}</div>
        <div class="kpi-accent" style="background: #f59e0b;"></div>
    </article>

    <article class="kpi-card">
        <div class="kpi-top"><span class="kpi-title">Total Transaksi</span></div>
        <div class="kpi-value">{{ $totalTransaksi ?? 0 }} <small style="font-size: 12px; color: #64748b;">transaksi</small></div>
        <div class="kpi-foot">{{ !empty($isFiltered) ? 'Sesuai filter aktif' : 'Tercatat resmi di sistem' }}</div>
        <div class="kpi-accent" style="background: #3b82f6;"></div>
    </article>
</div>

<div class="data-panel">
    <div class="filter-bar">
        <div>
            <h3 style="font: 700 15px 'Manrope', sans-serif; color: #0f172a; margin: 0 0 2px;">Daftar Penjualan</h3>
            <p style="font-size: 11px; color: #64748b; margin: 0;">{{ $penjualan->total() }} transaksi ditemukan</p>
        </div>

        <form class="filter-bar-form" method="GET" action="{{ route('admin.penjualan.index') }}">
            <input type="search" name="q" value="{{ $q }}" placeholder="Cari pengepul / jenis / catatan...">
            <select name="pengepul_id">
                <option value="Semua">Semua Pengepul</option>
                @foreach($daftarPengepul as $p)
                    <option value="{{ $p->id }}" {{ (string) $pengepulId === (string) $p->id ? 'selected' : '' }}>{{ $p->nama }}</option>
                @endforeach
            </select>
            <select name="jenis_sampah_id">
                <option value="Semua">Semua Jenis Sampah</option>
                @foreach($daftarJenisSampah as $j)
                    <option value="{{ $j->id }}" {{ (string) $jenisSampahId === (string) $j->id ? 'selected' : '' }}>{{ $j->nama_jenis }}</option>
                @endforeach
            </select>
            <input type="date" name="start_date" value="{{ $startDate }}" title="Tanggal awal">
            <input type="date" name="end_date" value="{{ $endDate }}" title="Tanggal akhir">
            <button class="btn-filter" type="submit">Filter</button>
            @if(!empty($isFiltered))
                <a class="btn-filter" href="{{ route('admin.penjualan.index') }}">Reset</a>
            @endif
        </form>
    </div>

    <div class="desktop-table" style="overflow-x: auto;">
        <table class="sales-table">
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Pengepul</th>
                    <th>Jenis Sampah</th>
                    <th style="text-align: right;">Berat</th>
                    <th style="text-align: right;">Harga/kg</th>
                    <th style="text-align: right;">Total Pendapatan</th>
                    <th style="text-align: right;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($penjualan as $item)
                    <tr>
                        <td><strong>{{ \Carbon\Carbon::parse($item->tanggal_penjualan)->format('d M Y') }}</strong></td>
                        <td>{{ $item->pengepul->nama ?? '—' }}</td>
                        <td><span class="pill-jenis">{{ $item->jenisSampah->nama_jenis ?? '—' }}</span></td>
                        <td style="text-align: right;">{{ number_format($item->berat_kg, 2, ',', '.') }} kg</td>
                        <td style="text-align: right;">Rp {{ number_format($item->harga_jual_per_kg, 0, ',', '.') }}</td>
                        <td style="text-align: right;"><strong style="color: #16865b;">Rp {{ number_format($item->total_pendapatan, 0, ',', '.') }}</strong></td>
                        <td style="text-align: right; white-space: nowrap;">
                            <a class="act-btn" href="{{ route('admin.penjualan.show', $item) }}">Detail</a>
                            <a class="act-btn edit" href="{{ route('admin.penjualan.edit', $item) }}">Edit</a>
                            <form method="POST" action="{{ route('admin.penjualan.destroy', $item) }}" onsubmit="return confirm('Hapus penjualan ini? Stok gudang akan dikembalikan otomatis.')" style="display: inline;">
                                @csrf
                                @method('DELETE')
                                <button class="act-btn delete" type="submit">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align: center; padding: 40px; color: #64748b;">
                            Belum ada data penjualan ke pengepul.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mobile-cards">
        @forelse($penjualan as $item)
            <div class="mobile-card">
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <span class="pill-jenis">{{ $item->jenisSampah->nama_jenis ?? '—' }}</span>
                    <strong style="color: #16865b;">Rp {{ number_format($item->total_pendapatan, 0, ',', '.') }}</strong>
                </div>
                <div style="font-size: 12px; color: #0f172a; font-weight: 600;">{{ $item->pengepul->nama ?? '—' }}</div>
                <div style="font-size: 11px; color: #64748b;">
                    {{ \Carbon\Carbon::parse($item->tanggal_penjualan)->format('d M Y') }} &bull;
                    {{ number_format($item->berat_kg, 2, ',', '.') }} kg &times; Rp {{ number_format($item->harga_jual_per_kg, 0, ',', '.') }}
                </div>
                <div style="display: flex; gap: 8px; padding-top: 8px; border-top: 1px solid #f1f5f9;">
                    <a class="act-btn" style="flex: 1; justify-content: center;" href="{{ route('admin.penjualan.show', $item) }}">Detail</a>
                    <a class="act-btn edit" style="flex: 1; justify-content: center;" href="{{ route('admin.penjualan.edit', $item) }}">Edit</a>
                    <form method="POST" action="{{ route('admin.penjualan.destroy', $item) }}" onsubmit="return confirm('Hapus penjualan ini? Stok gudang akan dikembalikan otomatis.')" style="flex: 1; display: flex;">
                        @csrf
                        @method('DELETE')
                        <button class="act-btn delete" style="width: 100%; justify-content: center;" type="submit">Hapus</button>
                    </form>
                </div>
            </div>
        @empty
            <div style="text-align: center; padding: 32px; color: #64748b;">Belum ada data penjualan ke pengepul.</div>
        @endforelse
    </div>

    @if($penjualan->hasPages())
        <div style="padding: 14px 20px; border-top: 1px solid #f1f5f9;">
            {{ $penjualan->links() }}
        </div>
    @endif
</div>
@endsection
