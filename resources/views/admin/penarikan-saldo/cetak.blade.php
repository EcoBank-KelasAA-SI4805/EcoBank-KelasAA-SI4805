<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Penarikan Saldo · EcoBank</title>
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; color: #0f172a; margin: 0; padding: 24px; background: #f8fafc; }
        .sheet { max-width: 960px; margin: 0 auto; background: #fff; padding: 32px; border: 1px solid #e2e8f0; border-radius: 12px; }
        .header { display: flex; justify-content: space-between; align-items: flex-start; border-bottom: 2px solid #2f7a6e; padding-bottom: 16px; margin-bottom: 18px; }
        .header h1 { margin: 0 0 4px; font-size: 20px; color: #0f172a; }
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
        .signs { display: flex; justify-content: space-between; margin-top: 32px; font-size: 12px; text-align: center; }
        .sign-box { min-width: 180px; }
        .sign-line { margin-top: 52px; border-top: 1px solid #cbd5e1; padding-top: 6px; font-weight: 600; color: #334155; }
            @media screen and (max-width: 600px) {
            body { padding: 12px; }
            .sheet { padding: 16px; overflow-x: auto; }
            .header { flex-direction: column; gap: 8px; }
            .meta { text-align: left; }
                table { font-size: 9px; }
                th, td { width: auto !important; padding: 4px 3px; overflow-wrap: normal; }
                .sign-box { min-width: 0; }
            }
        @media screen and (max-width: 380px) {
            body { padding: 6px; }
            .sheet { padding: 10px 6px; }
            table { font-size: 8px; }
            th, td { padding: 3px 1px; }
        }
        @media print {
            body { background: #fff; padding: 0; }
            .actions { display: none; }
            .sheet { border: none; padding: 0; }
        }
    </style>
</head>
<body>
    <div class="actions">
        <a href="{{ route('admin.penarikan-saldo.index', request()->query()) }}" class="btn">Kembali</a>
        <button onclick="window.print()" class="btn btn-primary">Cetak / Simpan PDF</button>
    </div>

    <div class="sheet">
        <div class="header">
            <div>
                <h1>Laporan Rekap Penarikan Saldo</h1>
                <p>EcoBank — Sistem Manajemen Bank Sampah Digital</p>
            </div>
            <div class="meta">
                <div>Dicetak: {{ now()->format('d M Y, H:i') }} WIB</div>
                <div>Total Pengajuan: <strong>{{ $items->count() }}</strong></div>
            </div>
        </div>

        <div class="filter-info">
            <span><strong>Status:</strong> {{ $status ? ucfirst($status) : 'Semua Status' }}</span>
            <span><strong>Pencarian:</strong> {{ $q ?: '-' }}</span>
            <span><strong>Periode:</strong> {{ $dariTanggal ?: 'Awal' }} s/d {{ $sampaiTanggal ?: 'Sekarang' }}</span>
        </div>

        <table>
            <thead>
                <tr>
                    <th style="width:36px;">No</th>
                    <th style="width:120px;">Tanggal</th>
                    <th>Nasabah</th>
                    <th>NIK</th>
                    <th>Metode Penarikan</th>
                    <th>Status</th>
                    <th class="right" style="width:130px;">Nominal</th>
                </tr>
            </thead>
            <tbody>
                @forelse($items as $index => $item)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $item->created_at?->format('d M Y, H:i') }}</td>
                        <td>{{ $item->nasabah?->nama ?? '-' }}</td>
                        <td>{{ $item->nasabah?->nik ?: '-' }}</td>
                        <td>{{ $item->metodePenarikan?->nama_metode ?? '-' }}</td>
                        <td>{{ $item->statusLabel() }}</td>
                        <td class="right">Rp {{ number_format((float) $item->jumlah, 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align:center;color:#64748b;padding:24px;">Tidak ada data penarikan pada filter yang dipilih.</td>
                    </tr>
                @endforelse
            </tbody>
            <tfoot>
                <tr class="total-row">
                    <td colspan="6">Total Nominal Seluruh Pengajuan</td>
                    <td class="right">Rp {{ number_format($totalNominal, 0, ',', '.') }}</td>
                </tr>
                <tr class="total-row">
                    <td colspan="6">Total Sudah Dicairkan (Status Selesai)</td>
                    <td class="right">Rp {{ number_format($totalSelesai, 0, ',', '.') }}</td>
                </tr>
            </tfoot>
        </table>

        <div class="signs">
            <div class="sign-box">
                <div>Dibuat Oleh,</div>
                <div class="sign-line">Petugas Bank Sampah</div>
            </div>
            <div class="sign-box">
                <div>Mengetahui,</div>
                <div class="sign-line">Pengelola / Admin EcoBank</div>
            </div>
        </div>
    </div>
</body>
</html>