@extends('layouts.admin')
@section('title', 'Penukaran Reward')
@section('breadcrumb', 'Katalog Reward / Penukaran')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/gracia_p11_p12.css') }}?v={{ file_exists(public_path('css/gracia_p11_p12.css')) ? filemtime(public_path('css/gracia_p11_p12.css')) : '1' }}">
@endpush

@section('content')
<div class="page-heading">
    <div>
        <div class="eyebrow">REWARD · RIWAYAT PENUKARAN</div>
        <h1>Penukaran Reward</h1>
        <p>Kelola status penukaran reward oleh nasabah secara cepat dan transparan.</p>
    </div>
</div>

@if ($errors->any())
    <div class="flash-container">
        <div class="flash-msg error"><span>{{ $errors->first() }}</span></div>
    </div>
@endif

<div class="panel">
    <div class="table-scroll">
        <table class="table-responsive-cards">
            <thead>
                <tr>
                    <th>TANGGAL</th>
                    <th>NASABAH</th>
                    <th>REWARD</th>
                    <th>POIN</th>
                    <th>STATUS</th>
                    <th class="align-right">AKSI</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($penukaran as $item)
                    <tr>
                        <td data-label="Tanggal">{{ $item->created_at->format('d M Y H:i') }}</td>
                        <td data-label="Nasabah"><strong>{{ $item->nasabah->nama ?? '-' }}</strong></td>
                        <td data-label="Reward">{{ $item->reward->nama_reward ?? '-' }}</td>
                        <td data-label="Poin"><strong>{{ number_format($item->poin_dipakai, 0, ',', '.') }}</strong> poin</td>
                        <td data-label="Status">
                            <span class="status {{ $item->status === 'batal' ? 'inactive' : ($item->status === 'diproses' ? 'pending' : 'success') }}">{{ ucfirst($item->status) }}</span>
                        </td>
                        <td data-label="Aksi" class="td-actions">
                            @if ($item->status === 'diproses')
                                <div class="action-group">
                                    <form method="POST" action="{{ route('admin.penukaran.update', $item) }}" style="margin:0;display:inline-flex;">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="diambil">
                                        <button type="submit" class="act-btn status-activate">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                                            <span>Diambil</span>
                                        </button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.penukaran.update', $item) }}"
                                          onsubmit="return confirm('Batalkan penukaran ini? Poin dan stok dikembalikan.')" style="margin:0;display:inline-flex;">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="batal">
                                        <button type="submit" class="act-btn delete">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                                            <span>Batalkan</span>
                                        </button>
                                    </form>
                                </div>
                            @else
                                <span style="color: var(--muted);">—</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="empty-table">
                            <div class="empty-state-box">
                                <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect width="18" height="18" x="3" y="3" rx="2"/><path d="M3 9h18"/><path d="M9 21V9"/></svg>
                                <p>Belum ada penukaran reward.</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($penukaran->hasPages())
        <div class="table-bottom">{{ $penukaran->links() }}</div>
    @endif
</div>
@endsection
