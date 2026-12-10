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

    public function penarikanSaldo(): HasMany
    {
        return $this->hasMany(PenarikanSaldo::class, 'metode_penarikan_id');
    }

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
}
