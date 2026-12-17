
@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3>Detail Pengangkutan</h3>
            <p class="text-muted">Informasi lengkap pengangkutan ke pengepul.</p>
        </div>

        <div>
            <a href="{{ route('admin.pengangkutan.edit', $angkut) }}"
               class="btn btn-warning">Edit</a>
            <a href="{{ route('admin.pengangkutan.index') }}"
               class="btn btn-secondary">Kembali</a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card">
        <div class="card-header">
            Informasi Pengangkutan
        </div>

        <div class="card-body">
            <table class="table table-bordered">
                <tr>
                    <th width="30%">ID Pengangkutan</th>
                    <td>{{ $angkut->id }}</td>
                </tr>
                <tr>
                    <th>Pengepul</th>
                    <td>{{ $angkut->pengepul?->nama ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Kendaraan</th>
                    <td>{{ $angkut->kendaraan ? $angkut->kendaraan->nama.' ('.$angkut->kendaraan->nomor_polisi.')' : '-' }}</td>
                </tr>
                <tr>
                    <th>Nama Sopir</th>
                    <td>{{ $angkut->sopir }}</td>
                </tr>
                <tr>
                    <th>Muatan</th>
                    <td>{{ number_format((float) $angkut->muatan_kg, 2, ',', '.') }} Kg</td>
                </tr>
                <tr>
                    <th>Tanggal Pengangkutan</th>
                    <td>{{ $angkut->tanggal?->format('d-m-Y') }}</td>
                </tr>
                <tr>
                    <th>Status</th>
                    <td>
                        @if($angkut->status === 'selesai')
                            <span class="badge bg-success">Selesai</span>
                        @elseif($angkut->status === 'di jalan')
                            <span class="badge bg-warning text-dark">Di Jalan</span>
                        @else
                            <span class="badge bg-secondary">Dijadwalkan</span>
                        @endif
                    </td>
                </tr>
            </table>
        </div>
    </div>
</div>
@endsection
