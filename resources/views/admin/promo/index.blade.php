
@extends('layouts.admin')

@section('title', 'Kelola Promo')
@section('breadcrumb', 'Kelola Promo')

@section('content')
<div class="page-heading">
    <div>
        <div class="eyebrow">P-04 · KELOLA PROMO</div>
        <h1>Kelola Promo</h1>
        <p>Kelola promo dan bonus harga untuk jenis sampah.</p>
    </div>
    <a class="btn btn-primary" href="{{ route('admin.promo.create') }}">
        + Tambah Promo
    </a>
</div>

@if(session('success'))
    <div class="flash success">{{ session('success') }}</div>
@endif

@if(session('error'))
    <div class="flash error">{{ session('error') }}</div>
@endif

<div class="panel">
    <div class="data-toolbar">
        <div>
            <h3>Daftar Promo</h3>
            <p>{{ $promos->total() }} promo terdaftar</p>
        </div>
    </div>

    <div class="table-scroll">
        <table class="table-responsive-cards">
            <thead>
                <tr>
                    <th>NAMA PROMO</th>
                    <th>JENIS SAMPAH</th>
                    <th>TIPE BONUS</th>
                    <th>NILAI BONUS</th>
                    <th>PERIODE PROMO</th>
                    <th>STATUS</th>
                    <th class="align-right">AKSI</th>
                </tr>
            </thead>

            <tbody>
                @forelse($promos as $item)
                <tr>
                    <td data-label="Nama Promo"><strong>{{ $item->nama }}</strong></td>

                    <td data-label="Jenis Sampah">{{ $item->jenisSampah->nama_jenis ?? '-' }}</td>

                    <td data-label="Tipe Bonus">
                        {{ $item->tipe_bonus === 'persen' ? 'Persentase' : 'Rupiah' }}
                    </td>

                    <td data-label="Nilai Bonus">
                        <strong>
                            @if($item->tipe_bonus === 'persen')
                                {{ number_format((float) $item->nilai_bonus, 2, ',', '.') }}%
                            @else
                                Rp&nbsp;{{ number_format((float) $item->nilai_bonus, 0, ',', '.') }}
                            @endif
                        </strong>
                    </td>

                    <td data-label="Periode Promo">
                        {{ $item->tgl_mulai->format('d/m/Y') }}
                        -
                        {{ $item->tgl_selesai->format('d/m/Y') }}
                    </td>

                    <td data-label="Status">
                        <span class="status {{ $item->statusClass() }}">{{ $item->statusLabel() }}</span>
                    </td>

                    <td data-label="Aksi" class="td-actions">
                        <div class="action-group">
                            <a class="act-btn view" href="{{ route('admin.promo.show', $item) }}" title="Detail">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
                                <span>Detail</span>
                            </a>

                            <a class="act-btn edit" href="{{ route('admin.promo.edit', $item) }}" title="Edit">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"/></svg>
                                <span>Edit</span>
                            </a>

                            <form method="POST"
                                  action="{{ route('admin.promo.destroy', $item) }}"
                                  onsubmit="return confirm('Yakin ingin menghapus promo ini?')"
                                  style="margin:0;display:inline-flex;">
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="act-btn delete" title="Hapus">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/></svg>
                                    <span>Hapus</span>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="empty-table">
                            <div class="empty-state-box">
                                <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect width="18" height="18" x="3" y="3" rx="2"/><path d="M3 9h18"/><path d="M9 21V9"/></svg>
                                <p>Belum ada data promo.</p>
                                <a class="btn btn-primary btn-sm" href="{{ route('admin.promo.create') }}">+ Tambah Data</a>
                            </div>
                        </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="table-bottom">
        {{ $promos->links() }}
    </div>
</div>
@endsection
