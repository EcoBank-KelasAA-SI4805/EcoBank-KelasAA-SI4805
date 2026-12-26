{{-- P-19: tabel riwayat mutasi stok (dipakai di riwayat & detail jenis) --}}
@php $tampilJenis = $tampilJenis ?? true; @endphp
<div class="table-scroll">
    <table>
        <thead>
            <tr>
                <th>TANGGAL</th>
                @if($tampilJenis)<th>JENIS SAMPAH</th>@endif
                <th>TIPE</th>
                <th class="align-right">PERUBAHAN</th>
                <th class="align-right">STOK SEBELUM → SESUDAH</th>
                <th>ALASAN</th>
                <th>DICATAT OLEH</th>
                <th class="align-right">AKSI</th>
            </tr>
        </thead>
        <tbody>
            @forelse($mutasi as $item)
                @php
                    $perubahan = (float) $item->perubahan;
                    $warna = $perubahan > 0 ? '#166534' : ($perubahan < 0 ? '#b91c1c' : '#64748b');
                    $statusClass = match($item->tipe) {
                        'masuk' => 'success',
                        'keluar' => 'inactive',
                        default => 'pending',
                    };
                @endphp
                <tr>
                    <td style="white-space:nowrap;">{{ $item->tanggal->translatedFormat('d M Y') }}</td>
                    @if($tampilJenis)
                        <td>
                            <a href="{{ route('admin.stok.show', $item->jenis_sampah_id) }}" style="font-weight:700; color:#0f172a;">{{ $item->jenisSampah?->nama_jenis ?? '—' }}</a>
                        </td>
                    @endif
                    <td><span class="status {{ $statusClass }}">{{ $item->label_tipe }}</span></td>
                    <td class="align-right" style="font-weight:800; color:{{ $warna }}; white-space:nowrap;">
                        {{ $perubahan > 0 ? '+' : ($perubahan < 0 ? '−' : '±') }}{{ number_format(abs($perubahan), 2, ',', '.') }} kg
                    </td>
                    <td class="align-right" style="color:#475569; white-space:nowrap;">
                        {{ number_format((float) $item->stok_sebelum, 2, ',', '.') }} → <strong>{{ number_format((float) $item->stok_sesudah, 2, ',', '.') }}</strong> kg
                    </td>
                    <td style="max-width:260px;">{{ $item->alasan }}</td>
                    <td>{{ $item->pencatat?->nama ?? '—' }}</td>
                    <td>
                        <div class="action-group">
                            @if($item->penjualan_id)
                                <a class="act-btn view" href="{{ route('admin.penjualan.show', $item->penjualan_id) }}"><span>Detail</span></a>
                            @else
                            <form method="POST" action="{{ route('admin.stok.destroy', $item) }}" onsubmit="return confirm('Hapus catatan {{ strtolower($item->label_tipe) }} ini? Stok akan dihitung ulang.')" style="margin:0; display:inline-flex;">
                                @csrf
                                @method('DELETE')
                                <button class="act-btn delete" type="submit" title="Hapus Catatan Stok">
                                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/></svg>
                                    <span>Hapus</span>
                                </button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="{{ $tampilJenis ? 8 : 7 }}" class="empty-table">Belum ada catatan mutasi stok.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>