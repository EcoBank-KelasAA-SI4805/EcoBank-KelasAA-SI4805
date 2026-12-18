<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Penjualan ke Pengepul · EcoBank</title>
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; color: #0f172a; margin: 0; padding: 24px; background: #f8fafc; }
        .sheet { max-width: 960px; margin: 0 auto; background: #fff; padding: 32px; border: 1px solid #e2e8f0; border-radius: 12px; }
        .header { display: flex; justify-content: space-between; align-items: flex-start; border-bottom: 2px solid #16865b; padding-bottom: 16px; margin-bottom: 20px; }
        .header h1 { margin: 0 0 4px; font-size: 20px; }
        .header p { margin: 0; font-size: 12px; color: #64748b; }
        table { width: 100%; border-collapse: collapse; font-size: 12px; margin-top: 12px; }
        th, td { border: 1px solid #e2e8f0; padding: 8px 10px; text-align: left; }
        th { background: #f1f5f9; font-weight: 700; color: #334155; }
        .right { text-align: right; }
        .total-row td { font-weight: 700; background: #f0fdf4; color: #166534; }
        .actions { max-width: 960px; margin: 0 auto 16px; display: flex; justify-content: flex-end; gap: 8px; }
        .btn { padding: 8px 16px; border-radius: 8px; font-size: 13px; font-weight: 600; cursor: pointer; text-decoration: none; border: 1px solid #cbd5e1; background: #fff; color: #334155; }
        .btn-primary { background: #16865b; color: #fff; border-color: #16865b; }
        @media print { body { background: #fff; padding: 0; } .actions { display: none; } .sheet { border: none; padding: 0; } }
    </style>
</head>
<body>
    <div class="actions">
        <a href="{{ route('admin.penjualan.index', request()->query()) }}" class="btn">Kembali</a>
        <button onclick="window.print()" class="btn btn-primary">Cetak / Simpan PDF</button>
    </div>

    <div class="sheet">
        <div class="header">
            <div>
                <h1>Laporan Penjualan ke Pengepul</h1>
                <p>EcoBank — Sistem Pengelolaan Bank Sampah Terpadu</p>
            </div>
            <div style="text-align: right; font-size: 12px; color: #64748b;">
                <div>Dicetak: {{ now()->format('d M Y, H:i') }}</div>
                <div>Total Transaksi: <strong>{{ $items->count() }}</strong></div>
            </div>
        </div>

        <table>
            <thead>
                <tr>
                    <th style="width: 36px;">No</th>
                    <th style="width: 100px;">Tanggal</th>
                    <th>Pengepul</th>
                    <th>Jenis Sampah</th>
                    <th class="right" style="width: 90px;">Berat (kg)</th>
                    <th class="right" style="width: 110px;">Harga/kg</th>
                    <th class="right" style="width: 130px;">Total Pendapatan</th>
                </tr>
            </thead>
            <tbody>
                @forelse($items as $index => $item)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ \Carbon\Carbon::parse($item->tanggal_penjualan)->format('d M Y') }}</td>
                        <td>{{ $item->pengepul->nama ?? '-' }}</td>
                        <td>{{ $item->jenisSampah->nama_jenis ?? '-' }}</td>
                        <td class="right">{{ number_format($item->berat_kg, 2, ',', '.') }}</td>
                        <td class="right">Rp {{ number_format($item->harga_jual_per_kg, 0, ',', '.') }}</td>
                        <td class="right">Rp {{ number_format($item->total_pendapatan, 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align: center; color: #64748b; padding: 20px;">Tidak ada data penjualan.</td>
                    </tr>
                @endforelse
                <tr class="total-row">
                    <td colspan="4" class="right">TOTAL</td>
                    <td class="right">{{ number_format($totalBerat, 2, ',', '.') }} kg</td>
                    <td></td>
                    <td class="right">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</td>
                </tr>
            </tbody>
        </table>
    </div>
</body>
</html>
