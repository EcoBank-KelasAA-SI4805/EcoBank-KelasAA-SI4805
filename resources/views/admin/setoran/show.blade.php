@extends('layouts.admin')
@section('title', 'Detail Setoran · ' . ($setoran->nasabah?->nama ?? 'Nasabah') . ' · ' . $setoran->tanggal->format('d M Y'))
@section('breadcrumb', 'Setoran Sampah / Detail')

@section('content')
<div class="page-heading">
    <div>
        <div class="eyebrow">
            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3v12"/><path d="m16 11-4 4-4-4"/><path d="M4 17v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-2"/></svg>
            P-15 · DETAIL SETORAN
        </div>
        <h1>Setoran #{{ $setoran->id }} · {{ $setoran->nasabah?->nama ?? '-' }}</h1>
        <p>Rincian jenis, berat, dan nilai rupiah setoran sampah.</p>
    </div>
    <div class="heading-actions">
        <a class="btn btn-outline" href="{{ route('admin.setoran.index') }}">← Daftar Setoran</a>
        <a class="btn btn-primary" href="{{ route('admin.setoran.edit', $setoran) }}">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"/></svg>
            Koreksi Setoran
        </a>
    </div>
</div>

<div class="panel" style="max-width: 920px;">
    <div class="detail-grid">
        <div class="detail-item">
            <small>TANGGAL SETORAN</small>
            <strong>{{ $setoran->tanggal->format('d F Y') }}</strong>
        </div>
        <div class="detail-item">
            <small>NASABAH</small>
            <strong>{{ $setoran->nasabah?->nama ?? '-' }}{{ $setoran->nasabah?->rw ? ' (RW ' . $setoran->nasabah->rw . ')' : '' }}</strong>
        </div>
        <div class="detail-item">
            <small>SALDO NASABAH SAAT INI</small>
            <strong>Rp&nbsp;{{ number_format($setoran->nasabah?->saldo ?? 0, 0, ',', '.') }}</strong>
        </div>
        <div class="detail-item">
            <small>PETUGAS PENCATAT</small>
            <strong>{{ $setoran->petugas?->nama ?? '-' }}</strong>
        </div>
        <div class="detail-item">
            <small>TOTAL BERAT</small>
            <strong>{{ number_format($setoran->total_berat, 2, ',', '.') }} kg</strong>
        </div>
        <div class="detail-item">
            <small>TOTAL RUPIAH</small>
            <strong style="color: #166534; font-size: 15px;">Rp&nbsp;{{ number_format($setoran->total_rupiah, 0, ',', '.') }}</strong>
        </div>
        <div class="detail-item">
            <small>POIN DIDAPAT</small>
            <strong>{{ number_format($setoran->poin, 0, ',', '.') }} poin</strong>
        </div>
        <div class="detail-item">
            <small>CATATAN</small>
            <strong>{{ $setoran->catatan ?: '-' }}</strong>
        </div>
        <div class="detail-item">
            <small>DICATAT PADA</small>
            <strong>{{ $setoran->created_at ? $setoran->created_at->format('d M Y, H:i') : '-' }}</strong>
        </div>
    </div>

    <div class="table-scroll">
        <table>
            <thead>
                <tr>
                    <th>JENIS SAMPAH</th>
                    <th>KATEGORI</th>
                    <th>BERAT</th>
                    <th>HARGA / SATUAN</th>
                    <th>BONUS PROMO</th>
                    <th class="align-right">SUBTOTAL</th>
                </tr>
            </thead>
            <tbody>
                @foreach($setoran->detail as $d)
                    <tr>
                        <td><strong>{{ $d->jenisSampah?->nama_jenis ?? '-' }}</strong></td>
                        <td>{{ $d->jenisSampah?->kategori ?? '-' }}</td>
                        <td>{{ number_format($d->berat, 2, ',', '.') }} kg</td>
                        <td>Rp&nbsp;{{ number_format($d->harga_per_kg, 0, ',', '.') }}</td>
                        <td>{{ (float) $d->bonus_per_kg > 0 ? '+Rp ' . number_format($d->bonus_per_kg, 0, ',', '.') : '-' }}</td>
                        <td class="align-right">Rp&nbsp;{{ number_format($d->subtotal, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
                <tr>
                    <td colspan="2"><strong>TOTAL</strong></td>
                    <td><strong>{{ number_format($setoran->total_berat, 2, ',', '.') }} kg</strong></td>
                    <td colspan="2"></td>
                    <td class="align-right"><strong style="color: #166534;">Rp&nbsp;{{ number_format($setoran->total_rupiah, 0, ',', '.') }}</strong></td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
@endsection
