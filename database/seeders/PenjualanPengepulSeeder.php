<?php

namespace Database\Seeders;

use App\Models\JenisSampah;
use App\Models\Nasabah;
use App\Models\Pengepul;
use App\Models\PenjualanPengepul;
use Illuminate\Database\Seeder;

class PenjualanPengepulSeeder extends Seeder
{
    public function run(): void
    {
        if (PenjualanPengepul::count() > 0) {
            return;
        }

        $pengepul = Pengepul::first() ?? Pengepul::create([
            'nama' => 'CV Sumber Daur Ulang Jaya',
            'kontak' => '081299887766',
            'alamat' => 'Jl. Industri Raya No. 45, Bandung',
            'jenis_dibeli' => 'Plastik, Kertas, Logam',
        ]);

        $petugas = Nasabah::where('role', 'Admin')->first() ?? Nasabah::first();
        $jenisList = JenisSampah::take(2)->get();

        foreach ($jenisList as $index => $jenis) {
            // Pastikan ada stok awal gudang
            if ((float) $jenis->stok_kg < 50) {
                $jenis->update(['stok_kg' => 100]);
            }

            $berat = $index === 0 ? 15.5 : 10.0;
            $hargaJual = max((float) $jenis->harga_per_kg + 500, 3000);

            PenjualanPengepul::create([
                'pengepul_id' => $pengepul->id,
                'jenis_sampah_id' => $jenis->id,
                'petugas_id' => $petugas?->id,
                'tanggal_penjualan' => now()->subDays($index + 1)->toDateString(),
                'berat_kg' => $berat,
                'harga_jual_per_kg' => $hargaJual,
                'total_pendapatan' => round($berat * $hargaJual, 2),
                'catatan' => 'Penjualan rutin ke pengepul mitra.',
            ]);
        }
    }
}
