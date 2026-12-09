<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PenjualanPengepul extends Model
{
    protected $table = 'penjualan_pengepul';

    protected $fillable = [
        'pengepul_id',
        'jenis_sampah_id',
        'petugas_id',
        'tanggal_penjualan',
        'berat_kg',
        'harga_jual_per_kg',
        'total_pendapatan',
        'catatan',
    ];

    protected $casts = [
        'tanggal_penjualan' => 'date',
        'berat_kg' => 'decimal:2',
        'harga_jual_per_kg' => 'decimal:2',
        'total_pendapatan' => 'decimal:2',
    ];

    public function pengepul(): BelongsTo
    {
        return $this->belongsTo(Pengepul::class, 'pengepul_id');
    }

    public function jenisSampah(): BelongsTo
    {
        return $this->belongsTo(JenisSampah::class, 'jenis_sampah_id');
    }

    public function petugas(): BelongsTo
    {
        return $this->belongsTo(Nasabah::class, 'petugas_id');
    }
}
