<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class JenisSampah extends Model
{
    protected $table = 'jenis_sampah';
    protected $fillable = ['nama_jenis', 'kategori', 'satuan', 'harga_per_kg', 'status_aktif'];
    protected $casts = ['harga_per_kg' => 'decimal:2', 'status_aktif' => 'boolean'];

    public const KATEGORI = ['Plastik', 'Kertas', 'Logam', 'Kaca', 'Lainnya'];
    public const SATUAN = ['kg', 'pcs', 'liter'];

    public function riwayatHarga(): HasMany
    {
        return $this->hasMany(RiwayatHarga::class, 'jenis_sampah_id');
    }

    public function mutasiStok(): HasMany
    {
        return $this->hasMany(MutasiStok::class, 'jenis_sampah_id');
    }

    public function scopeAktif($query)
    {
        return $query->where('status_aktif', true);
    }

    /**
     * Jenis dianggap "sudah dipakai" jika tercatat di setoran, stok gudang,
     * penjualan ke pengepul, atau promo. Tabelnya dibuat PBI lain, jadi dicek
     * dulu agar kode ini tidak error selama tabel itu belum ada.
     */
    public function sudahDipakai(): bool
    {
        $pemakai = [
            'detail_setoran' => 'jenis_sampah_id',
            'mutasi_stok' => 'jenis_sampah_id',
            'penjualan_pengepul' => 'jenis_sampah_id',
            'promo' => 'id_jenis',
        ];

        foreach ($pemakai as $tabel => $kolom) {
            if (Schema::hasTable($tabel) && DB::table($tabel)->where($kolom, $this->id)->exists()) {
                return true;
            }
        }

        return false;
    }
}
