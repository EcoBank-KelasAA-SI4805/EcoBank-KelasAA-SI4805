@extends('layouts.admin')
@section('title', 'Stok ' . $jenisSampah->nama_jenis)
@section('breadcrumb', 'Stok Gudang / ' . $jenisSampah->nama_jenis)

@section('content')
<div class="page-heading">
    <div>
        <div class="eyebrow">P-19 · DETAIL STOK PER JENIS</div>
        <h1>{{ $jenisSampah->nama_jenis }}</h1>
        <p>Kategori {{ $jenisSampah->kategori }} · rincian stok dan riwayat mutasi jenis ini.</p>
    </div>
    <div class="heading-actions">
        <a class="btn btn-outline" href="{{ route('admin.stok.index') }}">← Stok per Jenis</a>
        <a class="btn btn-outline" href="{{ route('admin.stok.opname', $jenisSampah) }}">Stok Opname</a>
        <a class="btn btn-primary" href="{{ route('admin.stok.create', ['jenis' => $jenisSampah->id]) }}">Catat Stok</a>
    </div>
</div>

<div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(160px, 1fr)); gap:14px; margin-bottom:20px;">
    @foreach([
        ['STOK SAAT INI', $ringkasan['stok'], '#0f172a', ''],
        ['DARI SETORAN', $ringkasan['setoran'], '#334155', ''],
        ['MASUK MANUAL', $ringkasan['masuk'], '#166534', '+'],
        ['KELUAR', $ringkasan['keluar'], '#b91c1c', '−'],
        ['PENYESUAIAN', abs($ringkasan['penyesuaian']), '#92400e', $ringkasan['penyesuaian'] > 0 ? '+' : ($ringkasan['penyesuaian'] < 0 ? '−' : '')],
    ] as [$label, $nilai, $warna, $tanda])
        <div style="background:#fff; border:1px solid var(--line); border-radius:var(--radius); padding:14px 18px;">
            <small style="font-size:10.5px; color:#64748b; font-weight:700;">{{ $label }}</small>
            <strong style="font-size:19px; color:{{ $warna }}; display:block;">{{ $tanda }}{{ number_format($nilai, 2, ',', '.') }} <span style="font-size:12px; font-weight:500;">kg</span></strong>
        </div>
    @endforeach
</div>

<div class="panel">
    <div class="data-toolbar">
        <div>
            <h3>Riwayat Mutasi {{ $jenisSampah->nama_jenis }}</h3>
            <p>{{ $mutasi->total() }} catatan manual & opname</p>
        </div>
    </div>

    @include('admin.stok._tabel-mutasi', ['mutasi' => $mutasi, 'tampilJenis' => false])

    <div class="table-bottom">
        <div>Menampilkan {{ $mutasi->count() }} dari {{ $mutasi->total() }} catatan</div>
        <div>{{ $mutasi->links() }}</div>
    </div>
</div>
@endsection