
@extends('layouts.admin')

@section('content')

<style>
    .detail-page {
        color: #243247;
        padding-bottom: 30px;
    }

    .detail-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 18px;
        margin-bottom: 25px;
    }

    .detail-eyebrow {
        color: #16845d;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 1.6px;
        margin-bottom: 8px;
    }

    .detail-title {
        font-size: 27px;
        font-weight: 800;
        color: #172b25;
        margin: 0 0 7px;
    }

    .detail-subtitle {
        color: #84918e;
        font-size: 13px;
        margin: 0;
    }

    .detail-actions {
        display: flex;
        gap: 9px;
    }

    .detail-btn {
        padding: 10px 17px;
        border-radius: 9px;
        font-size: 12px;
        font-weight: 700;
        text-decoration: none;
        transition: .2s;
    }

    .detail-btn-back {
        background: white;
        color: #52635d;
        border: 1px solid #e5ebe8;
    }

    .detail-btn-edit {
        background: #16845d;
        color: white;
        border: 1px solid #16845d;
    }

    .detail-btn:hover {
        transform: translateY(-2px);
        opacity: .9;
    }

    .detail-hero {
        background: linear-gradient(115deg, #116c4d, #23966b);
        border-radius: 16px;
        padding: 25px 28px;
        color: white;
        margin-bottom: 20px;
        position: relative;
        overflow: hidden;
    }

    .detail-hero::after {
        content: "";
        position: absolute;
        width: 190px;
        height: 190px;
        border: 30px solid rgba(255,255,255,.08);
        border-radius: 50%;
        right: -35px;
        top: -75px;
    }

    .hero-label {
        color: rgba(255,255,255,.75);
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 1.2px;
    }

    .hero-number {
        font-size: 29px;
        font-weight: 800;
        margin: 7px 0;
    }

    .hero-description {
        font-size: 12px;
        color: rgba(255,255,255,.8);
        margin: 0;
    }

    .detail-summary {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 15px;
        margin-bottom: 22px;
    }

    .summary-card {
        background: white;
        border: 1px solid #e9efec;
        border-radius: 13px;
        padding: 19px;
        display: flex;
        align-items: center;
        gap: 14px;
        box-shadow: 0 3px 12px rgba(28, 58, 45, .035);
    }

    .summary-icon {
        width: 45px;
        height: 45px;
        flex-shrink: 0;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 21px;
        background: #e9f7f0;
    }

    .summary-label {
        color: #899690;
        font-size: 11px;
        margin-bottom: 5px;
    }

    .summary-value {
        color: #253b32;
        font-size: 16px;
        font-weight: 800;
    }

    .detail-columns {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 18px;
    }

    .info-panel {
        background: white;
        border: 1px solid #e9efec;
        border-radius: 14px;
        overflow: hidden;
        box-shadow: 0 3px 12px rgba(28, 58, 45, .035);
    }

    .panel-heading {
        padding: 19px 21px;
        border-bottom: 1px solid #edf1ef;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .panel-heading-icon {
        width: 39px;
        height: 39px;
        border-radius: 11px;
        background: #e9f7f0;
        color: #16845d;
        display: flex;
        justify-content: center;
        align-items: center;
        font-size: 19px;
    }

    .panel-heading h5 {
        font-size: 14px;
        font-weight: 800;
        margin: 0 0 4px;
        color: #253b32;
    }

    .panel-heading p {
        font-size: 11px;
        color: #94a09b;
        margin: 0;
    }

    .panel-body {
        padding: 20px;
    }

    .info-item {
        padding: 13px 14px;
        border-radius: 9px;
        background: #f7f9f8;
        border: 1px solid #edf1ef;
        margin-bottom: 11px;
    }

    .info-item:last-child {
        margin-bottom: 0;
    }

    .info-label {
        color: #8a9891;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: .8px;
        margin-bottom: 6px;
    }

    .info-value {
        color: #263b32;
        font-size: 13px;
        font-weight: 700;
        overflow-wrap: anywhere;
    }

    .status-pill {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 7px 12px;
        border-radius: 30px;
        font-size: 11px;
        font-weight: 800;
    }

    .status-pill::before {
        content: "";
        width: 7px;
        height: 7px;
        background: currentColor;
        border-radius: 50%;
    }

    .status-selesai {
        color: #16845d;
        background: #e7f7ef;
    }

    .status-jalan {
        color: #a66b08;
        background: #fff5dc;
    }

    .status-jadwal {
        color: #64748b;
        background: #eef2f6;
    }

    .detail-footer {
        text-align: right;
        font-size: 11px;
        color: #a0aaa5;
        margin-top: 17px;
    }

    @media (max-width: 768px) {
        .detail-summary,
        .detail-columns {
            grid-template-columns: 1fr;
        }

        .detail-title {
            font-size: 22px;
        }

        .detail-hero {
            padding: 22px;
        }
    }
</style>

<div class="container-fluid detail-page">

    {{-- HEADER --}}
    <div class="detail-header">
        <div>
            <div class="detail-eyebrow">P-20 · OPERASIONAL ECOBANK</div>
            <h3 class="detail-title">Detail Pengangkutan</h3>
            <p class="detail-subtitle">
                Informasi lengkap aktivitas pengangkutan sampah ke mitra pengepul.
            </p>
        </div>

        <div class="detail-actions">
            <a href="{{ route('admin.pengangkutan.index') }}"
               class="detail-btn detail-btn-back">
                ← Kembali
            </a>

            <a href="{{ route('admin.pengangkutan.edit', $angkut) }}"
               class="detail-btn detail-btn-edit">
                ✎ Edit Pengangkutan
            </a>
        </div>
    </div>

    {{-- HERO --}}
    <div class="detail-hero">
        <div class="hero-label">DATA PENGANGKUTAN</div>
        <div class="hero-number">Pengangkutan #{{ $angkut->id }}</div>
        <p class="hero-description">
            Berikut adalah ringkasan dan informasi operasional pengangkutan.
        </p>
    </div>

    {{-- SUMMARY CARDS --}}
    <div class="detail-summary">

        <div class="summary-card">
            <div class="summary-icon">⚖️</div>
            <div>
                <div class="summary-label">Total Muatan</div>
                <div class="summary-value">
                    {{ number_format((float) $angkut->muatan_kg, 2, ',', '.') }} Kg
                </div>
            </div>
        </div>

        <div class="summary-card">
            <div class="summary-icon">📅</div>
            <div>
                <div class="summary-label">Tanggal Pengangkutan</div>
                <div class="summary-value">
                    {{ $angkut->tanggal?->format('d M Y') ?? '-' }}
                </div>
            </div>
        </div>

        <div class="summary-card">
            <div class="summary-icon">🚚</div>
            <div>
                <div class="summary-label">Status Pengangkutan</div>
                <div class="summary-value">
                    @if($angkut->status === 'selesai')
                        <span class="status-pill status-selesai">Selesai</span>
                    @elseif($angkut->status === 'di jalan')
                        <span class="status-pill status-jalan">Di Jalan</span>
                    @else
                        <span class="status-pill status-jadwal">Dijadwalkan</span>
                    @endif
                </div>
            </div>
        </div>

    </div>

    {{-- DETAIL PANELS --}}
    <div class="detail-columns">

        {{-- INFORMASI PENGEPUL --}}
        <div class="info-panel">
            <div class="panel-heading">
                <div class="panel-heading-icon">🏢</div>
                <div>
                    <h5>Informasi Pengepul</h5>
                    <p>Mitra penerima hasil pengangkutan sampah</p>
                </div>
            </div>

            <div class="panel-body">

                <div class="info-item">
                    <div class="info-label">NAMA PENGEPUL</div>
                    <div class="info-value">
                        {{ $angkut->pengepul?->nama ?? '-' }}
                    </div>
                </div>

                <div class="info-item">
                    <div class="info-label">KONTAK PENGEPUL</div>
                    <div class="info-value">
                        {{ $angkut->pengepul?->kontak ?? '-' }}
                    </div>
                </div>

                <div class="info-item">
                    <div class="info-label">ALAMAT PENGEPUL</div>
                    <div class="info-value">
                        {{ $angkut->pengepul?->alamat ?? '-' }}
                    </div>
                </div>

                <div class="info-item">
                    <div class="info-label">JENIS SAMPAH YANG DIBELI</div>
                    <div class="info-value">
                        {{ $angkut->pengepul?->jenis_dibeli ?? '-' }}
                    </div>
                </div>

            </div>
        </div>

        {{-- INFORMASI KENDARAAN --}}
        <div class="info-panel">
            <div class="panel-heading">
                <div class="panel-heading-icon">🚛</div>
                <div>
                    <h5>Informasi Kendaraan</h5>
                    <p>Armada dan petugas pelaksana pengangkutan</p>
                </div>
            </div>

            <div class="panel-body">

                <div class="info-item">
                    <div class="info-label">NAMA KENDARAAN</div>
                    <div class="info-value">
                        {{ $angkut->kendaraan?->nama ?? '-' }}
                    </div>
                </div>

                <div class="info-item">
                    <div class="info-label">NOMOR POLISI</div>
                    <div class="info-value">
                        {{ $angkut->kendaraan?->nomor_polisi ?? '-' }}
                    </div>
                </div>

                <div class="info-item">
                    <div class="info-label">JENIS KENDARAAN</div>
                    <div class="info-value">
                        {{ $angkut->kendaraan?->jenis ?? '-' }}
                    </div>
                </div>

                <div class="info-item">
                    <div class="info-label">NAMA SOPIR</div>
                    <div class="info-value">
                        {{ $angkut->sopir ?? '-' }}
                    </div>
                </div>

            </div>
        </div>

    </div>

    <div class="detail-footer">
        EcoBank · Sistem Informasi Pengelolaan Bank Sampah Terpadu
    </div>

</div>
@endsection
