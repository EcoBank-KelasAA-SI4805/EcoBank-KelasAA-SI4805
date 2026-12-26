<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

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

    public function penukaran(): HasMany
    {
        return $this->hasMany(PenukaranReward::class, 'reward_id');
    }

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

    public function statusLabel(): string
    {
        return $this->status_aktif ? 'Aktif' : 'Nonaktif';
    }

    public function tersedia(): bool
    {
        return $this->status_aktif && $this->stok > 0;
    }

    public function toCsvRow(int $no): array
    {
        return [
            $no,
            $this->nama_reward,
            $this->poin_harga,
            $this->stok,
            $this->statusLabel(),
            $this->deskripsi ?: '-',
        ];
    }
}
