<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Angkut extends Model
{
    public const STATUS_DIJADWALKAN = 'dijadwalkan';
    public const STATUS_DI_JALAN = 'di jalan';
    public const STATUS_SELESAI = 'selesai';

    public const STATUSES = [
        self::STATUS_DIJADWALKAN,
        self::STATUS_DI_JALAN,
        self::STATUS_SELESAI,
    ];
    protected $table = 'angkut';

    protected $fillable = [
        'id_pengepul',
        'id_kendaraan',
        'sopir',
        'muatan_kg',
        'tanggal',
        'status',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'muatan_kg' => 'decimal:2',
    ];

    public function pengepul(): BelongsTo
    {
        return $this->belongsTo(Pengepul::class, 'id_pengepul');
    }

    public function kendaraan(): BelongsTo
    {
        return $this->belongsTo(KendaraanPengangkut::class, 'id_kendaraan');
    }
}
