
@extends('layouts.admin')

@section('title', 'Pengangkutan ke Pengepul')
@section('breadcrumb', 'Pengangkutan')

@section('content')

<style>
    .pengangkutan-page {
        max-width: 1400px;
        margin: 0 auto;
    }

    .pengangkutan-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        margin-bottom: 24px;
        flex-wrap: wrap;
    }

    .pengangkutan-header h2 {
        font-size: 25px;
        font-weight: 700;
        color: #172b3a;
        margin-bottom: 7px;
    }

    .pengangkutan-header p {
        color: #718096;
        font-size: 14px;
        margin: 0;
    }

    .pengangkutan-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        padding: 10px 16px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        border: none;
        cursor: pointer;
        transition: .2s;
    }

    .btn-tambah {
        background: #16845c;
        color: white;
    }

    .btn-tambah:hover {
        background: #116d4b;
        color: white;
    }

    .pengangkutan-card {
        background: white;
        border: 1px solid #e5eaf0;
        border-radius: 13px;
        box-shadow: 0 4px 14px rgba(20, 40, 60, .04);
        margin-bottom: 18px;
        overflow: hidden;
    }

    .pengangkutan-card-body {
        padding: 21px;
    }

    .filter-title {
        font-size: 14px;
        font-weight: 700;
        color: #34495e;
        margin-bottom: 15px;
    }

    .filter-form {
        display: flex;
        align-items: end;
        gap: 12px;
        flex-wrap: wrap;
    }

    .filter-field {
        width: 260px;
        max-width: 100%;
    }

    .filter-field label {
        display: block;
        font-size: 12px;
        font-weight: 600;
        color: #475569;
        margin-bottom: 7px;
    }

    .filter-field select {
        width: 100%;
        min-height: 41px;
        border: 1px solid #dce3ea;
        border-radius: 8px;
        padding: 8px 12px;
        font-size: 13px;
        color: #334155;
        background: white;
    }

    .filter-field select:focus {
        outline: none;
        border-color: #16845c;
        box-shadow: 0 0 0 3px rgba(22, 132, 92, .1);
    }

    .btn-filter {
        background: #16845c;
        color: white;
    }

    .btn-filter:hover {
        background: #116d4b;
        color: white;
    }

    .btn-reset {
        background: #f1f5f9;
        color: #475569;
    }

    .btn-reset:hover {
        background: #e2e8f0;
        color: #334155;
    }

    .table-heading {
        padding: 20px 21px;
        border-bottom: 1px solid #edf0f4;
    }

    .table-heading h4 {
        font-size: 15px;
        font-weight: 700;
        color: #243746;
        margin: 0 0 5px;
    }

    .table-heading p {
        font-size: 12px;
        color: #8794a3;
        margin: 0;
    }

    .pengangkutan-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 850px;
    }

    .pengangkutan-table thead th {
        background: #f8fafc;
        color: #64748b;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .4px;
        padding: 15px 13px;
        border-bottom: 1px solid #e9eef3;
        white-space: nowrap;
    }

    .pengangkutan-table tbody td {
        padding: 15px 13px;
        font-size: 12px;
        color: #475569;
        border-bottom: 1px solid #edf0f4;
        vertical-align: middle;
    }

    .pengangkutan-table tbody tr:hover {
        background: #f9fcfa;
    }

    .status-badge {
        display: inline-block;
        padding: 6px 10px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 700;
        white-space: nowrap;
    }

    .status-selesai {
        background: #dcfce7;
        color: #15803d;
    }

    .status-jalan {
        background: #fef3c7;
        color: #a16207;
    }

    .status-jadwal {
        background: #e2e8f0;
        color: #475569;
    }

    .aksi-group {
        display: flex;
        gap: 5px;
        flex-wrap: wrap;
    }

    .aksi-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 6px 9px;
        border-radius: 6px;
        font-size: 11px;
        font-weight: 600;
        text-decoration: none;
        border: none;
        cursor: pointer;
    }

    .aksi-detail {
        background: #e0f2fe;
        color: #0369a1;
    }

    .aksi-edit {
        background: #fef3c7;
        color: #a16207;
    }

    .aksi-hapus {
        background: #fee2e2;
        color: #b91c1c;
    }

    .empty-data {
        padding: 45px 15px !important;
        text-align: center;
        color: #94a3b8 !important;
    }

    .empty-icon {
        font-size: 30px;
        display: block;
        margin-bottom: 10px;
    }

    .alert-success-custom {
        background: #dcfce7;
        border: 1px solid #bbf7d0;
        color: #166534;
        padding: 13px 16px;
        border-radius: 9px;
        font-size: 13px;
        margin-bottom: 18px;
    }

    .pagination-wrapper {
        padding: 17px 20px;
    }

    @media (max-width: 650px) {
        .pengangkutan-header {
            align-items: flex-start;
        }

        .filter-form {
            align-items: stretch;
        }

        .filter-field {
            width: 100%;
        }

        .pengangkutan-card-body {
            padding: 15px;
        }
    }
</style>

<div class="pengangkutan-page">

    <div class="pengangkutan-header">
        <div>
            <h2>Pengangkutan ke Pengepul</h2>
            <p>Kelola jadwal dan proses pengangkutan sampah ke pengepul.</p>
        </div>

        <a href="{{ route('admin.pengangkutan.create') }}"
           class="pengangkutan-btn btn-tambah">
            + Tambah Pengangkutan
        </a>
    </div>

    @if(session('success'))
        <div class="alert-success-custom">
            ✓ {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    {{-- FILTER STATUS --}}
    <div class="pengangkutan-card">
        <div class="pengangkutan-card-body">

            <div class="filter-title">Filter Data Pengangkutan</div>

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

                <button type="submit" class="pengangkutan-btn btn-filter">
                    Filter
                </button>

                <a href="{{ route('admin.pengangkutan.index') }}"
                   class="pengangkutan-btn btn-reset">
                    Reset
                </a>
            </form>

        </div>
    </div>

    {{-- TABEL PENGANGKUTAN --}}
    <div class="pengangkutan-card">

        <div class="table-heading">
            <h4>Daftar Pengangkutan</h4>
            <p>Informasi seluruh jadwal dan aktivitas pengangkutan sampah.</p>
        </div>

        <div class="table-responsive">

            <table class="pengangkutan-table">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Tanggal</th>
                        <th>Pengepul</th>
                        <th>Kendaraan</th>
                        <th>Sopir</th>
                        <th>Muatan (Kg)</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($angkut as $item)

                        <tr>
                            <td>{{ $angkut->firstItem() + $loop->index }}</td>

                            <td>
                                {{ $item->tanggal?->format('d-m-Y') ?? '-' }}
                            </td>

                            <td>{{ $item->pengepul?->nama ?? '-' }}</td>

                            <td>{{ $item->kendaraan?->nama ?? '-' }}<br><small>{{ $item->kendaraan?->nomor_polisi }}</small></td>

                            <td>{{ $item->sopir }}</td>

                            <td>
                                {{ number_format((float) $item->muatan_kg, 2, ',', '.') }}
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
                                <div class="aksi-group">

                                    <a href="{{ route('admin.pengangkutan.show', $item) }}"
                                       class="aksi-btn aksi-detail">
                                        Detail
                                    </a>

                                    <a href="{{ route('admin.pengangkutan.edit', $item) }}"
                                       class="aksi-btn aksi-edit">
                                        Edit
                                    </a>

                                    <form
                                        action="{{ route('admin.pengangkutan.destroy', $item) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus data pengangkutan ini?')"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="aksi-btn aksi-hapus">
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
                                <strong>Belum Ada Data Pengangkutan</strong>
                                <div>Data pengangkutan akan ditampilkan di sini.</div>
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
