<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengumuman extends Model
{
    protected $table = 'pengumuman';

    protected $fillable = [
        'judul',
        'kategori',
        'isi',
        'tanggal_tayang',
        'is_pinned',
    ];

    protected $casts = [
        'tanggal_tayang' => 'date',
        'is_pinned' => 'boolean',
    ];

    /**
     * Cek apakah pengumuman sudah mulai tayang hari ini atau sebelumnya
     */
    public function getIsTayangAttribute(): bool
    {
        return $this->tanggal_tayang ? $this->tanggal_tayang->lte(now()->startOfDay()) : false;
    }
}
