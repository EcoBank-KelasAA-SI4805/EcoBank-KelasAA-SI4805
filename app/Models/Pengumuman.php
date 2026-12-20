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

    public function scopeTayang($query)
    {
        return $query->whereDate('tanggal_tayang', '<=', now()->toDateString());
    }

    public function scopeTerjadwal($query)
    {
        return $query->whereDate('tanggal_tayang', '>', now()->toDateString());
    }

    public function scopeCari($query, string $keyword)
    {
        if ($keyword === '') {
            return $query;
        }

        return $query->where(function ($sub) use ($keyword) {
            $sub->where('judul', 'like', "%{$keyword}%")
                ->orWhere('isi', 'like', "%{$keyword}%");
        });
    }

    public function scopeFilterStatus($query, string $status)
    {
        if ($status === 'tayang') {
            return $query->tayang();
        }

        if ($status === 'terjadwal') {
            return $query->terjadwal();
        }

        return $query;
    }

    public function scopeFilterKategori($query, string $kategori)
    {
        if ($kategori === '' || $kategori === 'Semua') {
            return $query;
        }

        return $query->where('kategori', $kategori);
    }
}
