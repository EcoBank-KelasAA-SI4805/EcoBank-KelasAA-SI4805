<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reward extends Model
{
    protected $fillable = [
        'nama_reward',
        'poin_harga',
        'stok',
        'deskripsi',
        'status_aktif',
    ];

    protected $casts = [
        'poin_harga' => 'integer',
        'stok' => 'integer',
        'status_aktif' => 'boolean',
    ];

    public function scopeAktif($query)
    {
        return $query->where('status_aktif', true);
    }

    public function scopeCari($query, string $q)
    {
        if ($q === '') {
            return $query;
        }

        return $query->where(function ($sub) use ($q) {
            $sub->where('nama_reward', 'like', "%{$q}%")
                ->orWhere('deskripsi', 'like', "%{$q}%");
        });
    }

    public function scopeFilterStatus($query, string $status)
    {
        return match ($status) {
            'aktif' => $query->where('status_aktif', true),
            'nonaktif' => $query->where('status_aktif', false),
            'habis' => $query->where('stok', '<=', 0),
            default => $query,
        };
    }
}
