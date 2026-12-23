<?php

namespace Database\Seeders;

use App\Models\MetodePenarikan;
use App\Models\Nasabah;
use App\Models\PenarikanSaldo;
use App\Models\PenarikanSaldoLog;
use Illuminate\Database\Seeder;

class PenarikanSaldoSeeder extends Seeder
{
    public function run(): void
    {
        $admin = Nasabah::where('role', 'Admin')->first();
        $budi = Nasabah::where('email', 'budi@ecobank.test')->first() ?? Nasabah::where('role', 'Nasabah')->first();
        $siti = Nasabah::where('email', 'siti@ecobank.test')->first() ?? $budi;
        $ahmad = Nasabah::where('email', 'ahmad@ecobank.test')->first() ?? $budi;

        $metodeDefault = MetodePenarikan::first();
        $tunai = MetodePenarikan::where('kategori', 'tunai')->first() ?? $metodeDefault;
        $transfer = MetodePenarikan::where('kategori', 'transfer')->first() ?? $metodeDefault;
        $ewallet = MetodePenarikan::where('kategori', 'ewallet')->first() ?? $metodeDefault;

        if (!$budi || !$metodeDefault) {
            return;
        }

        $samples = [
            [$budi, $tunai, 25000, 'diajukan', 'Pengambilan tunai di loket drop point RW 05.', 0],
            [$siti, $transfer, 75000, 'disetujui', 'Sedang dijadwalkan transfer ke rekening BCA.', 1],
            [$siti, $tunai, 50000, 'selesai', 'Sudah diserahkan tunai oleh petugas kasir.', 2],
            [$ahmad, $ewallet, 20000, 'ditolak', 'Nomor dompet digital belum terverifikasi.', 3],
            [$budi, $transfer, 120000, 'selesai', 'Pencairan transfer bank periode minggu ini.', 4],
            [$ahmad, $tunai, 35000, 'selesai', 'Penarikan saldo rutin akhir pekan.', 6],
            [$siti, $ewallet, 65000, 'selesai', 'Pencairan saldo ke e-wallet aktif.', 9],
        ];

        foreach ($samples as [$owner, $metode, $jumlah, $status, $catatan, $daysAgo]) {
            $timestamp = now()->subDays($daysAgo);
            $item = PenarikanSaldo::create([
                'nasabah_id'          => $owner->id,
                'metode_penarikan_id' => $metode->id,
                'jumlah'              => $jumlah,
                'status'              => $status,
                'catatan'             => $catatan,
                'created_at'          => $timestamp,
                'updated_at'          => $timestamp,
            ]);

            PenarikanSaldoLog::create([
                'penarikan_saldo_id' => $item->id,
                'diubah_oleh_id'     => $owner->id,
                'status_lama'        => null,
                'status_baru'        => 'diajukan',
                'catatan'            => 'Pengajuan penarikan saldo dibuat.',
                'created_at'         => $timestamp,
                'updated_at'         => $timestamp,
            ]);

            if ($status !== 'diajukan') {
                PenarikanSaldoLog::create([
                    'penarikan_saldo_id' => $item->id,
                    'diubah_oleh_id'     => $admin?->id ?? $owner->id,
                    'status_lama'        => 'diajukan',
                    'status_baru'        => $status,
                    'catatan'            => $catatan,
                    'created_at'         => $timestamp->copy()->addMinutes(30),
                    'updated_at'         => $timestamp->copy()->addMinutes(30),
                ]);
            }
        }
    }
}