<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Angkut extends Model
{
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
}
