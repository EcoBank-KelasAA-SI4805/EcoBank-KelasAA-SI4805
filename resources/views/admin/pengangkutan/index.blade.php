
@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3>Pengangkutan ke Pengepul</h3>
            <p class="text-muted">Kelola jadwal dan proses pengangkutan sampah ke pengepul.</p>
        </div>

        <a href="{{ route('admin.pengangkutan.create') }}" class="btn btn-primary">
            + Tambah Pengangkutan
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card mb-3">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.pengangkutan.index') }}">
                <div class="row align-items-end">
                    <div class="col-md-4">
                        <label for="status" class="form-label">Filter Status</label>
                        <select name="status" id="status" class="form-select">
                            <option value="">Semua Status</option>
                            <option value="dijadwalkan" {{ $status === 'dijadwalkan' ? 'selected' : '' }}>
                                Dijadwalkan
                            </option>
                            <option value="di jalan" {{ $status === 'di jalan' ? 'selected' : '' }}>
                                Di Jalan
                            </option>
                            <option value="selesai" {{ $status === 'selesai' ? 'selected' : '' }}>
                                Selesai
                            </option>
                        </select>
                    </div>
                    <div class="col-md-3 mt-3 mt-md-0">
                        <button type="submit" class="btn btn-secondary">Filter</button>
                        <a href="{{ route('admin.pengangkutan.index') }}" class="btn btn-outline-secondary">
                            Reset
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-body table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-light">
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
                            <td>{{ $item->tanggal?->format('d-m-Y') }}</td>
                            <td>{{ $item->id_pengepul }}</td>
                            <td>{{ $item->id_kendaraan }}</td>
                            <td>{{ $item->sopir }}</td>
                            <td>{{ number_format((float) $item->muatan_kg, 2, ',', '.') }}</td>
                            <td>
                                @if($item->status === 'selesai')
                                    <span class="badge bg-success">Selesai</span>
                                @elseif($item->status === 'di jalan')
                                    <span class="badge bg-warning text-dark">Di Jalan</span>
                                @else
                                    <span class="badge bg-secondary">Dijadwalkan</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('admin.pengangkutan.show', $item) }}"
                                   class="btn btn-sm btn-info">Detail</a>
                                <a href="{{ route('admin.pengangkutan.edit', $item) }}"
                                   class="btn btn-sm btn-warning">Edit</a>

                                <form action="{{ route('admin.pengangkutan.destroy', $item) }}"
                                      method="POST" class="d-inline"
                                      onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted">
                                Belum ada data pengangkutan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            {{ $angkut->links() }}
        </div>
    </div>
</div>
@endsection
