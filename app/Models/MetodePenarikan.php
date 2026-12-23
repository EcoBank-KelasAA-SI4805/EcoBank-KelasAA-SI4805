<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MetodePenarikan extends Model
{
    protected $table = 'metode_penarikans';

    protected $fillable = [
        'nama_metode',
        'kategori',
        'minimal_tarik',
        'deskripsi',
        'status_aktif',
    ];

    protected $casts = [
        'minimal_tarik' => 'decimal:2',
        'status_aktif' => 'boolean',
    ];

    public function kategoriLabel(): string
    {
        return match ($this->kategori) {
            'transfer' => 'Transfer Bank',
            'ewallet' => 'E-Wallet',
            default => 'Kasir Tunai',
        };
    }

    public function kategoriClass(): string
    {
        return match ($this->kategori) {
            'transfer' => 'cat-transfer',
            'ewallet' => 'cat-ewallet',
            default => 'cat-tunai',
        };
    }

    public function scopeAktif($query)
    {
        return $query->where('status_aktif', true);
    }

    public function scopeFilterKategori($query, string $kategori)
    {
        if (!in_array($kategori, ['tunai', 'transfer', 'ewallet'], true)) {
            return $query;
        }

        return $query->where('kategori', $kategori);
    }

    public function scopeFilterStatus($query, string $status)
    {
        if ($status === 'aktif') {
            return $query->where('status_aktif', true);
        }

        if ($status === 'nonaktif') {
            return $query->where('status_aktif', false);
        }

        return $query;
    }

    public function scopeCari($query, string $q)
    {
        if ($q === '') {
            return $query;
        }

        return $query->where(function ($sub) use ($q) {
            $sub->where('nama_metode', 'like', "%{$q}%")
                ->orWhere('kategori', 'like', "%{$q}%")
                ->orWhere('deskripsi', 'like', "%{$q}%");
        });
    }

    public function penarikanSaldo(): HasMany
    {
        return $this->hasMany(PenarikanSaldo::class, 'metode_penarikan_id');
    }

    public function toCsvRow(int $no): array
    {
        return [
            $no,
            $this->nama_metode,
            $this->kategoriLabel(),
            (int) $this->minimal_tarik,
            $this->status_aktif ? 'Aktif' : 'Nonaktif',
            $this->deskripsi ?: '-',
        ];
    }
}
