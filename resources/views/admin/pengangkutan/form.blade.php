
@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="mb-4">
        <h3>{{ $isEdit ? 'Edit Pengangkutan' : 'Tambah Pengangkutan' }}</h3>
        <p class="text-muted">Lengkapi informasi pengangkutan sampah ke pengepul.</p>
    </div>

    <div class="card">
        <div class="card-body">
            <form
                action="{{ $isEdit ? route('admin.pengangkutan.update', $angkut) : route('admin.pengangkutan.store') }}"
                method="POST"
            >
                @csrf
                @if($isEdit)
                    @method('PUT')
                @endif

                <div class="mb-3">
                    <label for="id_pengepul" class="form-label">ID Pengepul</label>
                    <input
                        type="number"
                        name="id_pengepul"
                        id="id_pengepul"
                        class="form-control @error('id_pengepul') is-invalid @enderror"
                        value="{{ old('id_pengepul', $angkut->id_pengepul) }}"
                        min="1"
                        required
                    >
                    @error('id_pengepul')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="id_kendaraan" class="form-label">ID Kendaraan</label>
                    <input
                        type="number"
                        name="id_kendaraan"
                        id="id_kendaraan"
                        class="form-control @error('id_kendaraan') is-invalid @enderror"
                        value="{{ old('id_kendaraan', $angkut->id_kendaraan) }}"
                        min="1"
                        required
                    >
                    @error('id_kendaraan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="sopir" class="form-label">Nama Sopir</label>
                    <input
                        type="text"
                        name="sopir"
                        id="sopir"
                        class="form-control @error('sopir') is-invalid @enderror"
                        value="{{ old('sopir', $angkut->sopir) }}"
                        maxlength="255"
                        required
                    >
                    @error('sopir')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="muatan_kg" class="form-label">Muatan (Kg)</label>
                    <input
                        type="number"
                        name="muatan_kg"
                        id="muatan_kg"
                        class="form-control @error('muatan_kg') is-invalid @enderror"
                        value="{{ old('muatan_kg', $angkut->muatan_kg) }}"
                        min="0.01"
                        step="0.01"
                        required
                    >
                    @error('muatan_kg')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="tanggal" class="form-label">Tanggal Pengangkutan</label>
                    <input
                        type="date"
                        name="tanggal"
                        id="tanggal"
                        class="form-control @error('tanggal') is-invalid @enderror"
                        value="{{ old('tanggal', $angkut->tanggal?->format('Y-m-d')) }}"
                        required
                    >
                    @error('tanggal')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="status" class="form-label">Status Pengangkutan</label>
                    <select
                        name="status"
                        id="status"
                        class="form-select @error('status') is-invalid @enderror"
                        required
                    >
                        <option value="">-- Pilih Status --</option>
                        <option value="dijadwalkan" {{ old('status', $angkut->status) === 'dijadwalkan' ? 'selected' : '' }}>
                            Dijadwalkan
                        </option>
                        <option value="di jalan" {{ old('status', $angkut->status) === 'di jalan' ? 'selected' : '' }}>
                            Di Jalan
                        </option>
                        <option value="selesai" {{ old('status', $angkut->status) === 'selesai' ? 'selected' : '' }}>
                            Selesai
                        </option>
                    </select>
                    @error('status')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Pengangkutan' }}
                    </button>
                    <a href="{{ route('admin.pengangkutan.index') }}" class="btn btn-secondary">
                        Kembali
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
