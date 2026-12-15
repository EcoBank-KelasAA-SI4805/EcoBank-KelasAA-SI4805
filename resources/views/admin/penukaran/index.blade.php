@extends('layouts.admin')
@section('title', 'Penukaran Reward')
@section('breadcrumb', 'Katalog Reward / Penukaran')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/gracia_p11_p12.css') }}?v={{ file_exists(public_path('css/gracia_p11_p12.css')) ? filemtime(public_path('css/gracia_p11_p12.css')) : '1' }}">
@endpush

@section('content')
<div class="page-heading">
    <div>
        <h1>Penukaran Reward</h1>
        <p>Kelola status penukaran reward oleh nasabah.</p>
    </div>
</div>

@if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif
@if ($errors->any())
    <div class="alert alert-danger">{{ $errors->first() }}</div>
@endif

<div class="panel">
    <div style="overflow-x:auto;">
        <table style="width:100%;border-collapse:collapse;">
            <thead>
                <tr style="text-align:left;">
                    <th style="padding:10px;">Tanggal</th>
                    <th style="padding:10px;">Nasabah</th>
                    <th style="padding:10px;">Reward</th>
                    <th style="padding:10px;">Poin</th>
                    <th style="padding:10px;">Status</th>
                    <th style="padding:10px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($penukaran as $item)
                    <tr style="border-top:1px solid #e5e7eb;">
                        <td style="padding:10px;">{{ $item->created_at->format('d M Y H:i') }}</td>
                        <td style="padding:10px;">{{ $item->nasabah->nama ?? '-' }}</td>
                        <td style="padding:10px;">{{ $item->reward->nama_reward ?? '-' }}</td>
                        <td style="padding:10px;">{{ number_format($item->poin_dipakai, 0, ',', '.') }}</td>
                        <td style="padding:10px;">
                            <span class="status {{ $item->status === 'batal' ? 'inactive' : 'success' }}">{{ ucfirst($item->status) }}</span>
                        </td>
                        <td style="padding:10px;">
                            @if ($item->status === 'diproses')
                                <div style="display:flex;gap:8px;">
                                    <form method="POST" action="{{ route('admin.penukaran.update', $item) }}">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="diambil">
                                        <button type="submit" class="btn btn-primary">Tandai Diambil</button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.penukaran.update', $item) }}"
                                          onsubmit="return confirm('Batalkan penukaran ini? Poin dan stok dikembalikan.')">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="batal">
                                        <button type="submit" class="btn btn-outline">Batalkan</button>
                                    </form>
                                </div>
                            @else
                                -
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="padding:16px;text-align:center;">Belum ada penukaran reward.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div style="margin-top:16px;">{{ $penukaran->links() }}</div>
@endsection