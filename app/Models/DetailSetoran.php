<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

// P-15 Rincian setoran per jenis sampah
class DetailSetoran extends Model
{
    protected $table = 'detail_setoran';
    protected $fillable = ['setoran_id', 'jenis_sampah_id', 'berat', 'harga_per_kg', 'bonus_per_kg', 'subtotal'];
    protected $casts = [
        'berat' => 'decimal:2',
        'harga_per_kg' => 'decimal:2',
        'bonus_per_kg' => 'decimal:2',
        'subtotal' => 'decimal:2',
    ];

    public function setoran(): BelongsTo
    {
        return $this->belongsTo(Setoran::class, 'setoran_id');
    }

    public function jenisSampah(): BelongsTo
    {
        return $this->belongsTo(JenisSampah::class, 'jenis_sampah_id');
    }
}
