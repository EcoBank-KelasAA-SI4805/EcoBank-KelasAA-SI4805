<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

// P-15 CRUD Setoran Sampah
class Setoran extends Model
{
    protected $table = 'setoran';
    protected $fillable = ['nasabah_id', 'petugas_id', 'tanggal', 'total_berat', 'total_rupiah', 'catatan'];
    protected $casts = [
        'tanggal' => 'date',
        'total_berat' => 'decimal:2',
        'total_rupiah' => 'decimal:2',
    ];

    public function nasabah(): BelongsTo
    {
        return $this->belongsTo(Nasabah::class, 'nasabah_id');
    }

    public function petugas(): BelongsTo
    {
        return $this->belongsTo(Nasabah::class, 'petugas_id');
    }

    public function detail(): HasMany
    {
        return $this->hasMany(DetailSetoran::class, 'setoran_id');
    }
}
