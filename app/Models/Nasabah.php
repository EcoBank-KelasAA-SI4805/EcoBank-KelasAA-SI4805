<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Nasabah extends Authenticatable
{
    protected $table = 'nasabah';

    protected $fillable = [
        'nama',
        'email',
        'password',
        'role',
        'status',
        'nik',
        'alamat',
        'no_hp',
        'rw',
        'saldo',
        'poin',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'saldo' => 'decimal:2',
        'poin' => 'integer',
    ];

    public function isAdmin(): bool
    {
        return strcasecmp($this->role ?? '', 'Admin') === 0;
    }

    public function isPetugas(): bool
    {
        return strcasecmp($this->role ?? '', 'Petugas') === 0;
    }

    public function isNasabah(): bool
    {
        return strcasecmp($this->role ?? '', 'Nasabah') === 0;
    }

    public function isActive(): bool
    {
        return strcasecmp($this->status ?? '', 'Aktif') === 0;
    }

    /**
     * Alias accessor untuk $nasabah->name <-> $nasabah->nama
     */
    public function getNameAttribute(): ?string
    {
        return $this->attributes['nama'] ?? null;
    }

    public function setNameAttribute($value): void
    {
        $this->attributes['nama'] = $value;
    }

    public function setoran(): HasMany
    {
        return $this->hasMany(Setoran::class, 'nasabah_id');
    }

    public function peserta(): HasMany
    {
        return $this->hasMany(Peserta::class, 'id_nasabah');
    }

    /** Nasabah yang masih punya saldo atau riwayat tidak boleh dihapus. */
    public function punyaSaldoAtauRiwayat(): bool
    {
        return (float) $this->saldo > 0
            || $this->setoran()->exists()
            || $this->penarikanSaldo()->exists()
            || $this->penukaranReward()->exists()
            || $this->peserta()->exists();
    }

    public function penukaranReward(): HasMany
    {
        return $this->hasMany(PenukaranReward::class, 'nasabah_id');
    }

    public function penarikanSaldo(): HasMany
    {
        return $this->hasMany(PenarikanSaldo::class, 'nasabah_id');
    }
}
