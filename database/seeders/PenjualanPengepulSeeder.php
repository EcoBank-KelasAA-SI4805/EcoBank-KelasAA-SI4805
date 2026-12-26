<?php

namespace Database\Seeders;

use App\Models\JenisSampah;
use App\Models\MutasiStok;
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
            $stok = MutasiStok::stokSaatIni($jenis->id);
            if ($stok < 50) {
                MutasiStok::create([
                    'jenis_sampah_id' => $jenis->id,
                    'tipe' => MutasiStok::TIPE_MASUK,
                    'berat' => 100,
                    'perubahan' => 100,
                    'stok_sebelum' => $stok,
                    'stok_sesudah' => $stok + 100,
                    'alasan' => 'Stok awal gudang',
                    'tanggal' => now()->subDays(7)->toDateString(),
                    'dicatat_oleh' => $petugas?->id,
                ]);
                $stok += 100;
            }

            $berat = $index === 0 ? 15.5 : 10.0;
            $hargaJual = max((float) $jenis->harga_per_kg + 500, 3000);

            $penjualan = PenjualanPengepul::create([
                'pengepul_id' => $pengepul->id,
                'jenis_sampah_id' => $jenis->id,
                'petugas_id' => $petugas?->id,
                'tanggal_penjualan' => now()->subDays($index + 1)->toDateString(),
                'berat_kg' => $berat,
                'harga_jual_per_kg' => $hargaJual,
                'total_pendapatan' => round($berat * $hargaJual, 2),
                'catatan' => 'Penjualan rutin ke pengepul mitra.',
            ]);

            MutasiStok::create([
                'jenis_sampah_id' => $jenis->id,
                'tipe' => MutasiStok::TIPE_KELUAR,
                'berat' => $berat,
                'perubahan' => -$berat,
                'stok_sebelum' => $stok,
                'stok_sesudah' => $stok - $berat,
                'alasan' => 'Penjualan ke pengepul #' . $penjualan->id,
                'tanggal' => $penjualan->tanggal_penjualan,
                'dicatat_oleh' => $petugas?->id,
                'penjualan_id' => $penjualan->id,
            ]);
        }
    }
}
