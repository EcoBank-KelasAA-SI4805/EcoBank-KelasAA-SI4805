
@extends('layouts.admin')

@section('title', 'Pengangkutan ke Pengepul')
@section('breadcrumb', 'Pengangkutan')

@section('content')

<style>
    .angkut-page {
        max-width: 1450px;
        margin: auto;
        padding-bottom: 30px;
        color: #263b32;
    }

    .angkut-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 23px;
    }

    .angkut-eyebrow {
        color: #16845d;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 1.5px;
        margin-bottom: 7px;
    }

    .angkut-title {
        font-size: 25px;
        font-weight: 800;
        margin: 0 0 6px;
        color: #1d332a;
    }

    .angkut-subtitle {
        color: #87948e;
        font-size: 13px;
        margin: 0;
    }

    .angkut-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        padding: 10px 16px;
        border-radius: 9px;
        font-size: 12px;
        font-weight: 700;
        text-decoration: none;
        border: 1px solid transparent;
        cursor: pointer;
        transition: .2s;
        white-space: nowrap;
    }

    .angkut-btn:hover {
        transform: translateY(-2px);
    }

    .btn-add {
        color: white;
        background: #16845d;
        box-shadow: 0 4px 10px rgba(22,132,93,.15);
    }

    .btn-add:hover {
        color: white;
        background: #116c4b;
    }

    .angkut-summary {
        background: linear-gradient(110deg, #126c4d, #23966b);
        border-radius: 15px;
        padding: 23px 26px;
        color: white;
        margin-bottom: 19px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        overflow: hidden;
        position: relative;
    }

    .angkut-summary::after {
        content: "";
        width: 170px;
        height: 170px;
        border: 27px solid rgba(255,255,255,.08);
        border-radius: 50%;
        position: absolute;
        right: 35px;
        top: -90px;
    }

    .summary-label {
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 1px;
        color: rgba(255,255,255,.75);
    }

    .summary-number {
        font-size: 30px;
        font-weight: 800;
        margin: 5px 0;
    }

    .summary-description {
        font-size: 12px;
        color: rgba(255,255,255,.8);
        margin: 0;
    }

    .summary-symbol {
        font-size: 42px;
        margin-right: 20px;
        opacity: .9;
    }

    .angkut-card {
        background: white;
        border: 1px solid #e9efec;
        border-radius: 13px;
        box-shadow: 0 3px 13px rgba(28,58,45,.035);
        margin-bottom: 18px;
        overflow: hidden;
    }

    .card-heading {
        padding: 19px 21px;
        border-bottom: 1px solid #edf1ef;
    }

    .card-heading h5 {
        font-size: 14px;
        font-weight: 800;
        margin: 0 0 5px;
        color: #263b32;
    }

    .card-heading p {
        font-size: 11px;
        color: #94a09a;
        margin: 0;
    }

    .filter-body {
        padding: 20px 21px;
    }

    .filter-form {
        display: flex;
        align-items: end;
        gap: 12px;
        flex-wrap: wrap;
    }

    .filter-field {
        width: 280px;
        max-width: 100%;
    }

    .filter-field label {
        display: block;
        font-size: 11px;
        font-weight: 700;
        color: #64746c;
        margin-bottom: 7px;
    }

    .filter-field select {
        width: 100%;
        height: 42px;
        padding: 8px 12px;
        border: 1px solid #e0e8e3;
        border-radius: 8px;
        background: #fff;
        color: #34483e;
        font-size: 12px;
    }

    .filter-field select:focus {
        outline: none;
        border-color: #16845d;
        box-shadow: 0 0 0 3px rgba(22,132,93,.09);
    }

    .btn-filter {
        background: #16845d;
        color: white;
    }

    .btn-filter:hover {
        color: white;
        background: #116c4b;
    }

    .btn-reset {
        background: #f1f5f3;
        color: #607068;
        border-color: #e7ece9;
    }

    .btn-reset:hover {
        color: #34483e;
        background: #e7eeea;
    }

    .table-top {
        padding: 19px 21px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
        border-bottom: 1px solid #edf1ef;
    }

    .table-top h5 {
        font-size: 14px;
        font-weight: 800;
        color: #263b32;
        margin: 0 0 5px;
    }

    .table-top p {
        font-size: 11px;
        color: #94a09a;
        margin: 0;
    }

    .record-count {
        background: #e9f7f0;
        color: #16845d;
        border-radius: 20px;
        padding: 7px 12px;
        font-size: 11px;
        font-weight: 800;
    }

    .angkut-table {
        width: 100%;
        min-width: 950px;
        border-collapse: collapse;
    }

    .angkut-table thead th {
        background: #f7faf8;
        color: #84928b;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: .6px;
        text-transform: uppercase;
        padding: 15px 13px;
        border-bottom: 1px solid #eaf0ec;
        white-space: nowrap;
    }

    .angkut-table tbody td {
        padding: 15px 13px;
        font-size: 12px;
        color: #53635b;
        border-bottom: 1px solid #edf1ef;
        vertical-align: middle;
    }

    .angkut-table tbody tr {
        transition: .15s;
    }

    .angkut-table tbody tr:hover {
        background: #f8fcf9;
    }

    .row-number {
        color: #9aa69f;
        font-weight: 700;
    }

    .main-cell {
        color: #2c4036;
        font-weight: 700;
        font-size: 12px;
    }

    .sub-cell {
        color: #9aa59f;
        font-size: 10px;
        margin-top: 4px;
    }

    .vehicle-tag {
        display: inline-block;
        background: #f0f5f2;
        color: #52675b;
        border-radius: 6px;
        padding: 4px 7px;
        font-size: 10px;
        font-weight: 700;
        margin-top: 5px;
    }

    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 7px 10px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 800;
        white-space: nowrap;
    }

    .status-badge::before {
        content: "";
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: currentColor;
    }

    .status-selesai {
        color: #16845d;
        background: #e6f6ed;
    }

    .status-jalan {
        color: #a66b08;
        background: #fff4d9;
    }

    .status-jadwal {
        color: #64748b;
        background: #edf1f5;
    }

    .action-group {
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .action-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 7px 9px;
        border-radius: 7px;
        border: none;
        text-decoration: none;
        font-size: 10px;
        font-weight: 800;
        cursor: pointer;
        white-space: nowrap;
    }

    .action-detail {
        color: #1675a5;
        background: #e8f5fc;
    }

    .action-edit {
        color: #a66b08;
        background: #fff4d9;
    }

    .action-delete {
        color: #c04444;
        background: #fff0f0;
    }

    .action-btn:hover {
        opacity: .8;
    }

    .empty-data {
        padding: 55px 15px !important;
        text-align: center;
    }

    .empty-icon {
        font-size: 35px;
        display: block;
        margin-bottom: 12px;
    }

    .empty-title {
        font-weight: 800;
        color: #52635b;
        margin-bottom: 5px;
    }

    .empty-description {
        color: #9aa59f;
        font-size: 11px;
    }

    .pagination-wrapper {
        padding: 17px 20px;
    }

    .success-alert {
        padding: 13px 16px;
        border-radius: 9px;
        background: #e7f7ee;
        color: #16845d;
        border: 1px solid #ccebd9;
        font-size: 12px;
        margin-bottom: 17px;
    }

    @media (max-width: 700px) {
        .angkut-title {
            font-size: 21px;
        }

        .angkut-summary {
            padding: 19px;
        }

        .summary-symbol {
            font-size: 30px;
            margin-right: 0;
        }

        .filter-field {
            width: 100%;
        }

        .filter-form .angkut-btn {
            flex: 1;
        }
    }
</style>

<div class="angkut-page">

    {{-- HEADER --}}
    <div class="angkut-header">
        <div>
            <div class="angkut-eyebrow">P-20 · OPERASIONAL ECOBANK</div>
            <h2 class="angkut-title">Pengangkutan ke Pengepul</h2>
            <p class="angkut-subtitle">
                Kelola jadwal, armada, dan proses pengangkutan sampah ke pengepul.
            </p>
        </div>

        <a href="{{ route('admin.pengangkutan.create') }}"
           class="angkut-btn btn-add">
            + Tambah Pengangkutan
        </a>
    </div>

    @if(session('success'))
        <div class="success-alert">
            ✓ {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    {{-- RINGKASAN --}}
    <div class="angkut-summary">
        <div>
            <div class="summary-label">TOTAL DATA PENGANGKUTAN</div>
            <div class="summary-number">{{ $angkut->total() }}</div>
            <p class="summary-description">
                Seluruh data pengangkutan yang tercatat di EcoBank.
            </p>
        </div>
        <div class="summary-symbol">🚚</div>
    </div>

    {{-- FILTER --}}
    <div class="angkut-card">
        <div class="card-heading">
            <h5>Filter Pengangkutan</h5>
            <p>Gunakan filter untuk menemukan data berdasarkan status.</p>
        </div>

        <div class="filter-body">
            <form method="GET"
                  action="{{ route('admin.pengangkutan.index') }}"
                  class="filter-form">

                <div class="filter-field">
                    <label for="status">Status Pengangkutan</label>
                    <select name="status" id="status">
                        <option value="">Semua Status</option>
                        <option value="dijadwalkan"
                            {{ $status === 'dijadwalkan' ? 'selected' : '' }}>
                            Dijadwalkan
                        </option>
                        <option value="di jalan"
                            {{ $status === 'di jalan' ? 'selected' : '' }}>
                            Di Jalan
                        </option>
                        <option value="selesai"
                            {{ $status === 'selesai' ? 'selected' : '' }}>
                            Selesai
                        </option>
                    </select>
                </div>

                <button type="submit" class="angkut-btn btn-filter">
                    ⌕ Terapkan Filter
                </button>

                <a href="{{ route('admin.pengangkutan.index') }}"
                   class="angkut-btn btn-reset">
                    ↻ Reset
                </a>
            </form>
        </div>
    </div>

    {{-- TABEL --}}
    <div class="angkut-card">

        <div class="table-top">
            <div>
                <h5>Daftar Data Pengangkutan</h5>
                <p>Informasi mitra, kendaraan, sopir, dan status pengangkutan.</p>
            </div>

            <span class="record-count">
                {{ $angkut->total() }} Data
            </span>
        </div>

        <div class="table-responsive">
            <table class="angkut-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Tanggal</th>
                        <th>Pengepul</th>
                        <th>Kendaraan</th>
                        <th>Sopir</th>
                        <th>Muatan</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($angkut as $item)
                        <tr>
                            <td class="row-number">
                                {{ $angkut->firstItem() + $loop->index }}
                            </td>

                            <td>
                                <div class="main-cell">
                                    {{ $item->tanggal?->format('d M Y') ?? '-' }}
                                </div>
                            </td>

                            <td>
                                <div class="main-cell">
                                    {{ $item->pengepul?->nama ?? 'Pengepul tidak ditemukan' }}
                                </div>
                                <div class="sub-cell">
                                    ID Mitra: #{{ $item->id_pengepul }}
                                </div>
                            </td>

                            <td>
                                <div class="main-cell">
                                    {{ $item->kendaraan?->nama ?? 'Kendaraan tidak ditemukan' }}
                                </div>
                                <div class="vehicle-tag">
                                    {{ $item->kendaraan?->nomor_polisi ?? '-' }}
                                </div>
                            </td>

                            <td>
                                <div class="main-cell">
                                    {{ $item->sopir ?? '-' }}
                                </div>
                            </td>

                            <td>
                                <div class="main-cell">
                                    {{ number_format((float) $item->muatan_kg, 2, ',', '.') }}
                                    Kg
                                </div>
                            </td>

                            <td>
                                @if($item->status === 'selesai')
                                    <span class="status-badge status-selesai">
                                        Selesai
                                    </span>
                                @elseif($item->status === 'di jalan')
                                    <span class="status-badge status-jalan">
                                        Di Jalan
                                    </span>
                                @else
                                    <span class="status-badge status-jadwal">
                                        Dijadwalkan
                                    </span>
                                @endif
                            </td>

                            <td>
                                <div class="action-group">
                                    <a href="{{ route('admin.pengangkutan.show', $item) }}"
                                       class="action-btn action-detail">
                                        Detail
                                    </a>

                                    <a href="{{ route('admin.pengangkutan.edit', $item) }}"
                                       class="action-btn action-edit">
                                        Edit
                                    </a>

                                    <form
                                        action="{{ route('admin.pengangkutan.destroy', $item) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus data pengangkutan ini?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="action-btn action-delete">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="empty-data">
                                <span class="empty-icon">🚚</span>
                                <div class="empty-title">
                                    Belum Ada Data Pengangkutan
                                </div>
                                <div class="empty-description">
                                    Data pengangkutan akan ditampilkan di sini.
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination-wrapper">
            {{ $angkut->links() }}
        </div>

    </div>
</div>

@endsection
