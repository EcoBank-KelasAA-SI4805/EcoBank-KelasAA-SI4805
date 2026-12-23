@extends('layouts.admin')
@section('title', 'Riwayat Penukaran Reward')
@section('breadcrumb', 'Katalog Reward / Riwayat Penukaran')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/gracia_p11_p12.css') }}?v={{ file_exists(public_path('css/gracia_p11_p12.css')) ? filemtime(public_path('css/gracia_p11_p12.css')) : '1' }}">
@endpush

@section('content')
<div class="page-heading">
    <div>
        <h1>Riwayat Penukaran Reward</h1>
        <p>Poin kamu saat ini: <strong>{{ number_format(auth()->user()->poin ?? 0, 0, ',', '.') }}</strong></p>
    </div>
    <a class="btn btn-outline" href="{{ route('rewards.public') }}">← Katalog Reward</a>
</div>

@if ($errors->any())
    <div class="flash-container">
        <div class="flash-msg error"><span>⚠ {{ $errors->first() }}</span></div>
    </div>
@endif

<div class="panel">
    <div style="overflow-x:auto;">
        <table class="table-responsive-cards" style="width:100%;border-collapse:collapse;">
            <thead>
                <tr style="text-align:left;">
                    <th style="padding:10px;">Tanggal</th>
                    <th style="padding:10px;">Reward</th>
                    <th style="padding:10px;">Poin Dipakai</th>
                    <th style="padding:10px;">Status</th>
                    <th style="padding:10px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($penukaran as $item)
                    <tr style="border-top:1px solid #e5e7eb;">
                        <td data-label="Tanggal" style="padding:10px;">{{ $item->created_at->format('d M Y H:i') }}</td>
                        <td data-label="Reward" style="padding:10px;">{{ $item->reward->nama_reward ?? '-' }}</td>
                        <td data-label="Poin Dipakai" style="padding:10px;">{{ number_format($item->poin_dipakai, 0, ',', '.') }}</td>
                        <td data-label="Status" style="padding:10px;">
                            <span class="status {{ $item->status === 'batal' ? 'inactive' : 'success' }}">{{ ucfirst($item->status) }}</span>
                        </td>
                        <td data-label="Aksi" class="td-actions" style="padding:10px;">
                            @if ($item->status === 'diproses')
                                <form method="POST" action="{{ route('penukaran.batal', $item) }}"
                                      onsubmit="return confirm('Batalkan penukaran ini? Poin akan dikembalikan.')">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-outline">Batalkan</button>
                                </form>
                            @else
                                -
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="padding:16px;text-align:center;">Belum ada penukaran reward.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div style="margin-top:16px;">{{ $penukaran->links() }}</div>
@endsection