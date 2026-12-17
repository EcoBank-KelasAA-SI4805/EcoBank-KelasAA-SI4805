
@extends('layouts.admin')

@section('title', $isEdit ? 'Edit Pengangkutan' : 'Tambah Pengangkutan')
@section('breadcrumb', 'Pengangkutan')

@section('content')
<style>
    .angkut-page {
        max-width: 1050px;
        margin: 0 auto;
    }

    .angkut-header {
        margin-bottom: 24px;
    }

    .angkut-header h2 {
        font-size: 25px;
        font-weight: 700;
        color: #172b3a;
        margin: 0 0 7px;
    }

    .angkut-header p {
        color: #718096;
        font-size: 14px;
        margin: 0;
    }

    .angkut-card {
        background: #fff;
        border: 1px solid #e5eaf0;
        border-radius: 14px;
        box-shadow: 0 4px 14px rgba(20, 40, 60, 0.05);
        overflow: hidden;
    }

    .angkut-card-header {
        padding: 20px 24px;
        border-bottom: 1px solid #edf0f4;
        display: flex;
        align-items: center;
        gap: 13px;
    }

    .angkut-icon {
        width: 43px;
        height: 43px;
        border-radius: 12px;
        background: #e5f7ef;
        color: #16845c;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 21px;
    }

    .angkut-card-header h4 {
        font-size: 16px;
        font-weight: 700;
        margin: 0 0 4px;
        color: #243746;
    }

    .angkut-card-header p {
        font-size: 12px;
        color: #8794a3;
        margin: 0;
    }

    .angkut-card-body {
        padding: 25px;
    }

    .angkut-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 21px;
    }

    .angkut-field {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .angkut-field label {
        font-size: 13px;
        font-weight: 600;
        color: #34495e;
    }

    .angkut-field input,
    .angkut-field select {
        width: 100%;
        min-height: 43px;
        padding: 10px 13px;
        border: 1px solid #dce3ea;
        border-radius: 8px;
        background: #fff;
        color: #243746;
        font-size: 13px;
        outline: none;
        box-sizing: border-box;
        transition: border-color .2s, box-shadow .2s;
    }

    .angkut-field input:focus,
    .angkut-field select:focus {
        border-color: #16845c;
        box-shadow: 0 0 0 3px rgba(22, 132, 92, .10);
    }

    .angkut-field input.is-invalid,
    .angkut-field select.is-invalid {
        border-color: #dc3545;
    }

    .angkut-hint {
        color: #94a3b8;
        font-size: 11px;
    }

    .angkut-error {
        color: #dc3545;
        font-size: 12px;
    }

    .angkut-actions {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        margin-top: 28px;
        padding-top: 20px;
        border-top: 1px solid #edf0f4;
    }

    .angkut-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        padding: 11px 19px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
        border: none;
        transition: .2s;
    }

    .angkut-btn-primary {
        background: #16845c;
        color: #fff;
    }

    .angkut-btn-primary:hover {
        background: #116d4b;
        color: #fff;
    }

    .angkut-btn-secondary {
        background: #f1f5f9;
        color: #475569;
    }

    .angkut-btn-secondary:hover {
        background: #e2e8f0;
        color: #334155;
    }

    @media (max-width: 650px) {
        .angkut-grid {
            grid-template-columns: 1fr;
        }

        .angkut-card-body {
            padding: 18px;
        }

        .angkut-actions {
            flex-direction: column-reverse;
        }

        .angkut-btn {
            width: 100%;
        }
    }
</style>

<div class="angkut-page">

    <div class="angkut-header">
        <h2>{{ $isEdit ? 'Edit Pengangkutan' : 'Tambah Pengangkutan' }}</h2>
        <p>Kelola informasi jadwal pengangkutan sampah ke pengepul.</p>
    </div>

    <div class="angkut-card">

        <div class="angkut-card-header">
            <div class="angkut-icon">🚚</div>
            <div>
                <h4>Informasi Pengangkutan</h4>
                <p>Lengkapi seluruh informasi sesuai data pengangkutan.</p>
            </div>
        </div>

        <div class="angkut-card-body">

            <form
                action="{{ $isEdit ? route('admin.pengangkutan.update', $angkut) : route('admin.pengangkutan.store') }}"
                method="POST"
            >
                @csrf

                @if($isEdit)
                    @method('PUT')
                @endif

                <div class="angkut-grid">

                    <div class="angkut-field">
                        <label for="id_pengepul">Pengepul *</label>
                        <select
                            name="id_pengepul"
                            id="id_pengepul"
                            class="@error('id_pengepul') is-invalid @enderror"
                            required
                        >
                            <option value="">-- Pilih Pengepul --</option>
                            @foreach($daftarPengepul as $item)
                                <option value="{{ $item->id }}" @selected((string) old('id_pengepul', $angkut->id_pengepul) === (string) $item->id)>
                                    {{ $item->nama }}
                                </option>
                            @endforeach
                        </select>
                        @error('id_pengepul')
                            <span class="angkut-error">{{ $message }}</span>
                        @enderror
                        @if($daftarPengepul->isEmpty())
                            <span class="angkut-hint">Belum ada data pengepul. Tambahkan dulu di menu Data Pengepul.</span>
                        @endif
                    </div>

                    <div class="angkut-field">
                        <label for="id_kendaraan">Kendaraan *</label>
                        <select
                            name="id_kendaraan"
                            id="id_kendaraan"
                            class="@error('id_kendaraan') is-invalid @enderror"
                            required
                        >
                            <option value="">-- Pilih Kendaraan --</option>
                            @foreach($daftarKendaraan as $item)
                                <option value="{{ $item->id }}" @selected((string) old('id_kendaraan', $angkut->id_kendaraan) === (string) $item->id)>
                                    {{ $item->nama }} ({{ $item->nomor_polisi }})
                                </option>
                            @endforeach
                        </select>
                        @error('id_kendaraan')
                            <span class="angkut-error">{{ $message }}</span>
                        @enderror
                        @if($daftarKendaraan->isEmpty())
                            <span class="angkut-hint">Belum ada kendaraan berstatus tersedia.</span>
                        @endif
                    </div>

                    <div class="angkut-field">
                        <label for="sopir">Nama Sopir *</label>
                        <input
                            type="text"
                            name="sopir"
                            id="sopir"
                            class="@error('sopir') is-invalid @enderror"
                            value="{{ old('sopir', $angkut->sopir) }}"
                            maxlength="255"
                            placeholder="Masukkan nama sopir"
                            required
                        >
                        @error('sopir')
                            <span class="angkut-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="angkut-field">
                        <label for="muatan_kg">Muatan Sampah (Kg) *</label>
                        <input
                            type="number"
                            name="muatan_kg"
                            id="muatan_kg"
                            class="@error('muatan_kg') is-invalid @enderror"
                            value="{{ old('muatan_kg', $angkut->muatan_kg) }}"
                            min="0.01"
                            step="0.01"
                            placeholder="Contoh: 150.50"
                            required
                        >
                        @error('muatan_kg')
                            <span class="angkut-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="angkut-field">
                        <label for="tanggal">Tanggal Pengangkutan *</label>
                        <input
                            type="date"
                            name="tanggal"
                            id="tanggal"
                            class="@error('tanggal') is-invalid @enderror"
                            value="{{ old('tanggal', $angkut->tanggal?->format('Y-m-d')) }}"
                            required
                        >
                        @error('tanggal')
                            <span class="angkut-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="angkut-field">
                        <label for="status">Status Pengangkutan *</label>
                        <select
                            name="status"
                            id="status"
                            class="@error('status') is-invalid @enderror"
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
                            <span class="angkut-error">{{ $message }}</span>
                        @enderror
                    </div>

                </div>

                <div class="angkut-actions">
                    <a href="{{ route('admin.pengangkutan.index') }}" class="angkut-btn angkut-btn-secondary">
                        ← Kembali
                    </a>

                    <button type="submit" class="angkut-btn angkut-btn-primary">
                        ✓ {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Pengangkutan' }}
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>
@endsection
