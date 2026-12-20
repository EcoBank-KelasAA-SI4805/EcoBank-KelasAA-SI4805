<?php

namespace Database\Seeders;

use App\Models\MetodePenarikan;
use App\Models\Nasabah;
use App\Models\PenarikanSaldo;
use Illuminate\Database\Seeder;

class PenarikanSaldoSeeder extends Seeder
{
    /**
     * Seeder data contoh P-16 Penarikan Saldo (Gracia Gebriella Sianturi).
     */
    public function run(): void
    {
        if (PenarikanSaldo::count() > 0) {
            return;
        }

        $budi  = Nasabah::where('email', 'nasabah@ecobank.test')->first() ?? Nasabah::where('role', 'Nasabah')->first();
        $siti  = Nasabah::where('email', 'siti@ecobank.test')->first() ?? $budi;
        $ahmad = Nasabah::where('email', 'ahmad@ecobank.test')->first() ?? $budi;

        $metodeDefault = MetodePenarikan::first();
        $tunai         = MetodePenarikan::where('kategori', 'tunai')->first() ?? $metodeDefault;
        $transfer      = MetodePenarikan::where('kategori', 'transfer')->first() ?? $metodeDefault;
        $ewallet       = MetodePenarikan::where('kategori', 'ewallet')->first() ?? $metodeDefault;

        if (!$budi || !$metodeDefault) {
            return;
        }

        PenarikanSaldo::create([
            'nasabah_id'          => $budi->id,
            'metode_penarikan_id' => $tunai->id,
            'jumlah'              => 25000,
            'status'              => 'diajukan',
            'catatan'             => 'Pengambilan tunai di loket drop point RW 05.',
        ]);

        PenarikanSaldo::create([
            'nasabah_id'          => $siti->id,
            'metode_penarikan_id' => $transfer->id,
            'jumlah'              => 75000,
            'status'              => 'disetujui',
            'catatan'             => 'Sedang dijadwalkan transfer ke rekening BCA.',
        ]);

        PenarikanSaldo::create([
            'nasabah_id'          => $siti->id,
            'metode_penarikan_id' => $tunai->id,
            'jumlah'              => 50000,
            'status'              => 'selesai',
            'catatan'             => 'Sudah diserahkan tunai oleh petugas kasir.',
        ]);

        PenarikanSaldo::create([
            'nasabah_id'          => $ahmad->id,
            'metode_penarikan_id' => $ewallet->id,
            'jumlah'              => 20000,
            'status'              => 'ditolak',
            'catatan'             => 'Nomor dompet digital belum terverifikasi.',
        ]);
    }
}
