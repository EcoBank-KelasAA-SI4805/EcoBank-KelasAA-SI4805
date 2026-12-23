<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Penarikan {{ $nasabah->nama }} · EcoBank</title>
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; color: #0f172a; margin: 0; padding: 24px; background: #f8fafc; }
        .sheet { max-width: 880px; margin: 0 auto; background: #fff; padding: 30px; border: 1px solid #e2e8f0; border-radius: 12px; }
        .header { display: flex; justify-content: space-between; align-items: flex-start; border-bottom: 2px solid #2f7a6e; padding-bottom: 14px; margin-bottom: 16px; }
        .header h1 { margin: 0 0 4px; font-size: 19px; }
        .header p { margin: 0; font-size: 12px; color: #64748b; }
        .meta { text-align: right; font-size: 12px; color: #64748b; line-height: 1.5; }
        .info-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 12px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 12px 14px; margin-bottom: 16px; font-size: 12px; }
        .info-grid small { display: block; color: #64748b; font-size: 10px; font-weight: 700; }
        .info-grid strong { font-size: 13.5px; color: #0f172a; }
        table { width: 100%; border-collapse: collapse; font-size: 12px; }
        th, td { border: 1px solid #e2e8f0; padding: 8px 10px; text-align: left; }
        th { background: #f1f5f9; font-weight: 700; color: #334155; }
        .right { text-align: right; }
        .total-row td { font-weight: 700; background: #f0fdf4; color: #166534; }
        .actions { max-width: 880px; margin: 0 auto 14px; display: flex; justify-content: flex-end; gap: 8px; }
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
        <a href="{{ route('penarikan-saldo.public', request()->query()) }}" class="btn">Kembali</a>
        <button onclick="window.print()" class="btn btn-primary">Cetak / Simpan PDF</button>
    </div>

    <div class="sheet">
        <div class="header">
            <div>
                <h1>Rekap Riwayat Penarikan Saldo Nasabah</h1>
                <p>EcoBank — Sistem Manajemen Bank Sampah Digital</p>
            </div>
            <div class="meta">
                <div>Dicetak: {{ now()->format('d M Y, H:i') }} WIB</div>
                <div>Jumlah Transaksi: <strong>{{ $items->count() }}</strong></div>
            </div>
        </div>

        <div class="info-grid">
            <div>
                <small>NAMA NASABAH</small>
                <strong>{{ $nasabah->nama }}</strong>
            </div>
            <div>
                <small>NIK / RW</small>
                <strong>{{ $nasabah->nik ?: '-' }} / RW {{ $nasabah->rw ?: '-' }}</strong>
            </div>
            <div>
                <small>SALDO TERSEDIA</small>
                <strong style="color:#2f7a6e;">Rp {{ number_format((float) ($nasabah->saldo ?? 0), 0, ',', '.') }}</strong>
            </div>
        </div>

        <table>
            <thead>
                <tr>
                    <th style="width:36px;">No</th>
                    <th style="width:120px;">Tanggal</th>
                    <th>Metode Penarikan</th>
                    <th>Status</th>
                    <th>Catatan</th>
                    <th class="right" style="width:130px;">Nominal</th>
                </tr>
            </thead>
            <tbody>
                @forelse($items as $index => $item)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $item->created_at?->format('d M Y, H:i') }}</td>
                        <td>{{ $item->metodePenarikan?->nama_metode ?? '-' }}</td>
                        <td>{{ $item->statusLabel() }}</td>
                        <td>{{ $item->catatan ?: '-' }}</td>
                        <td class="right">Rp {{ number_format((float) $item->jumlah, 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align:center;color:#64748b;padding:24px;">Belum ada riwayat penarikan pada filter ini.</td>
                    </tr>
                @endforelse
            </tbody>
            <tfoot>
                <tr class="total-row">
                    <td colspan="5">Total Saldo Sudah Dicairkan (Status Selesai)</td>
                    <td class="right">Rp {{ number_format($totalDicairkan, 0, ',', '.') }}</td>
                </tr>
            </tfoot>
        </table>
    </div>
</body>
</html>