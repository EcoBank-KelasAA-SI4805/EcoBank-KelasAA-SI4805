<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Katalog Reward · EcoBank</title>
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; color: #0f172a; margin: 0; padding: 24px; background: #f8fafc; }
        .sheet { max-width: 960px; margin: 0 auto; background: #fff; padding: 32px; border: 1px solid #e2e8f0; border-radius: 12px; }
        .header { display: flex; justify-content: space-between; align-items: flex-start; border-bottom: 2px solid #2f7a6e; padding-bottom: 16px; margin-bottom: 18px; }
        .header h1 { margin: 0 0 4px; font-size: 20px; }
        .header p { margin: 0; font-size: 12px; color: #64748b; }
        .meta { text-align: right; font-size: 12px; color: #64748b; line-height: 1.5; }
        .filter-info { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 10px 14px; font-size: 12px; color: #475569; margin-bottom: 14px; display: flex; gap: 18px; flex-wrap: wrap; }
        table { width: 100%; border-collapse: collapse; font-size: 12px; margin-top: 8px; }
        th, td { border: 1px solid #e2e8f0; padding: 8px 10px; text-align: left; }
        th { background: #f1f5f9; font-weight: 700; color: #334155; }
        .right { text-align: right; }
        .total-row td { font-weight: 700; background: #f0fdf4; color: #166534; }
        .actions { max-width: 960px; margin: 0 auto 16px; display: flex; justify-content: flex-end; gap: 8px; }
        .btn { padding: 8px 16px; border-radius: 8px; font-size: 13px; font-weight: 600; cursor: pointer; text-decoration: none; border: 1px solid #cbd5e1; background: #fff; color: #334155; }
        .btn-primary { background: #2f7a6e; color: #fff; border-color: #2f7a6e; }
            @media screen and (max-width: 600px) {
            body { padding: 12px; }
            .sheet { padding: 16px; overflow-x: auto; }
            .header { flex-direction: column; gap: 8px; }
            .meta { text-align: left; }
                table { font-size: 9px; }
                th, td { width: auto !important; padding: 4px 3px; overflow-wrap: normal; }
                .sign-box { min-width: 0; }
            }
        @media print { body { background: #fff; padding: 0; } .actions { display: none; } .sheet { border: none; padding: 0; } }
    </style>
</head>
<body>
    <div class="actions">
        <a href="{{ route('admin.rewards.index', request()->query()) }}" class="btn">Kembali</a>
        <button onclick="window.print()" class="btn btn-primary">Cetak / Simpan PDF</button>
    </div>

    <div class="sheet">
        <div class="header">
            <div>
                <h1>Laporan Katalog &amp; Stok Reward</h1>
                <p>EcoBank — Sistem Manajemen Bank Sampah Digital</p>
            </div>
            <div class="meta">
                <div>Dicetak: {{ now()->format('d M Y, H:i') }} WIB</div>
                <div>Total Item: <strong>{{ $items->count() }}</strong> (Aktif: {{ $totalAktif }})</div>
            </div>
        </div>

        <div class="filter-info">
            <span><strong>Status:</strong> {{ $status ? ucfirst($status) : 'Semua Status' }}</span>
            <span><strong>Pencarian:</strong> {{ $q ?: '-' }}</span>
        </div>

        <table>
            <thead>
                <tr>
                    <th style="width:36px;">No</th>
                    <th>Nama Reward</th>
                    <th class="right" style="width:110px;">Poin Tukar</th>
                    <th class="right" style="width:90px;">Stok Unit</th>
                    <th style="width:100px;">Status</th>
                    <th>Deskripsi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($items as $index => $item)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $item->nama_reward }}</td>
                        <td class="right">{{ number_format($item->poin_harga, 0, ',', '.') }} pts</td>
                        <td class="right">{{ $item->stok }}</td>
                        <td>{{ $item->statusLabel() }}</td>
                        <td>{{ $item->deskripsi ?: '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align:center;color:#64748b;padding:24px;">Tidak ada data reward untuk dicetak.</td>
                    </tr>
                @endforelse
            </tbody>
            <tfoot>
                <tr class="total-row">
                    <td colspan="3">Total Unit Stok Reward</td>
                    <td class="right">{{ number_format($totalStok, 0, ',', '.') }}</td>
                    <td colspan="2"></td>
                </tr>
            </tfoot>
        </table>
    </div>
</body>
</html>