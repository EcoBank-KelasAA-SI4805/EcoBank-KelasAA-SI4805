<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private const ALASAN_AWAL = 'Penyesuaian stok awal dari data penjualan lama';

    public function up(): void
    {
        if (Schema::hasColumn('mutasi_stok', 'penjualan_id')) {
            return;
        }

        Schema::table('mutasi_stok', function (Blueprint $table) {
            $table->foreignId('penjualan_id')->nullable()->constrained('penjualan_pengepul')->cascadeOnDelete();
        });

        $this->pindahkanDataLama();
    }

    public function down(): void
    {
        if (! Schema::hasColumn('mutasi_stok', 'penjualan_id')) {
            return;
        }

        DB::table('mutasi_stok')->whereNotNull('penjualan_id')->orWhere('alasan', self::ALASAN_AWAL)->delete();

        Schema::table('mutasi_stok', function (Blueprint $table) {
            $table->dropConstrainedForeignId('penjualan_id');
        });
    }

    /**
     * Sebelumnya penjualan mengurangi jenis_sampah.stok_kg yang terpisah dari Stok Gudang.
     * Penjualan lama dicatat sebagai stok keluar, dan bila stok gudang tidak cukup untuk
     * menutupnya, ditambahkan stok awal agar hasil akhirnya tidak kurang dari stok_kg.
     */
    private function pindahkanDataLama(): void
    {
        foreach (DB::table('jenis_sampah')->get() as $jenis) {
            $penjualan = DB::table('penjualan_pengepul')->where('jenis_sampah_id', $jenis->id)
                ->orderBy('tanggal_penjualan')->orderBy('id')->get();

            $stok = round((float) DB::table('detail_setoran')->where('jenis_sampah_id', $jenis->id)->sum('berat')
                + (float) DB::table('mutasi_stok')->where('jenis_sampah_id', $jenis->id)->sum('perubahan'), 2);

            $sisa = $stok - (float) $penjualan->sum('berat_kg');
            $tambahan = round(max($sisa, (float) ($jenis->stok_kg ?? 0), 0) - $sisa, 2);

            if ($tambahan > 0) {
                $this->catat($jenis->id, 'masuk', $tambahan, $stok, self::ALASAN_AWAL,
                    $penjualan->first()->tanggal_penjualan ?? now()->toDateString());
                $stok = round($stok + $tambahan, 2);
            }

            foreach ($penjualan as $p) {
                $this->catat($jenis->id, 'keluar', (float) $p->berat_kg, $stok,
                    'Penjualan ke pengepul #' . $p->id, $p->tanggal_penjualan, $p->id, $p->petugas_id);
                $stok = round($stok - (float) $p->berat_kg, 2);
            }
        }
    }

    private function catat(int $jenisId, string $tipe, float $berat, float $stok, string $alasan, string $tanggal, ?int $penjualanId = null, ?int $petugasId = null): void
    {
        $perubahan = $tipe === 'keluar' ? -$berat : $berat;

        DB::table('mutasi_stok')->insert([
            'jenis_sampah_id' => $jenisId,
            'tipe' => $tipe,
            'berat' => $berat,
            'perubahan' => $perubahan,
            'stok_sebelum' => $stok,
            'stok_sesudah' => round($stok + $perubahan, 2),
            'alasan' => $alasan,
            'tanggal' => $tanggal,
            'dicatat_oleh' => $petugasId,
            'penjualan_id' => $penjualanId,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
};
