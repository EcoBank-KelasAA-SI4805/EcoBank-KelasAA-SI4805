<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Promo extends Model
{
    protected $table = 'promo';

    protected $fillable = [
        'nama',
        'id_jenis',
        'tipe_bonus',
        'nilai_bonus',
        'tgl_mulai',
        'tgl_selesai',
    ];

    protected $casts = [
        'nilai_bonus' => 'decimal:2',
        'tgl_mulai' => 'date',
        'tgl_selesai' => 'date',
    ];

    /** Promo yang periodenya mencakup tanggal tertentu. */
    public function scopeBerlakuPada($query, $tanggal)
    {
        return $query->whereDate('tgl_mulai', '<=', $tanggal)->whereDate('tgl_selesai', '>=', $tanggal);
    }

    /** Tambahan harga per satuan dari promo ini. */
    public function bonusPerKg(float $harga): float
    {
        return round($this->tipe_bonus === 'persen'
            ? $harga * (float) $this->nilai_bonus / 100
            : (float) $this->nilai_bonus, 2);
    }

    public function statusLabel(): string
    {
        return match (true) {
            $this->tgl_selesai->lt(today()) => 'Berakhir',
            $this->tgl_mulai->gt(today()) => 'Belum Mulai',
            default => 'Aktif',
        };
    }

    public function statusClass(): string
    {
        return match ($this->statusLabel()) {
            'Aktif' => 'success',
            'Belum Mulai' => 'pending',
            default => 'inactive',
        };
    }

    public function jenisSampah(): BelongsTo
    {
        return $this->belongsTo(JenisSampah::class, 'id_jenis');
    }
}
