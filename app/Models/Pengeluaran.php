<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengeluaran extends Model
{
    protected $table = 'pengeluaran';

    protected $fillable = [
        'tanggal',
        'kategori',
        'nominal',
        'keterangan',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'nominal' => 'decimal:2',
    ];

    /**
     * Format baris pengeluaran untuk ekspor CSV (P-13)
     */
    public function toCsvRow(int $no): array
    {
        return [
            $no,
            $this->tanggal?->format('Y-m-d') ?? $this->tanggal,
            $this->kategori,
            $this->keterangan ?? '-',
            (int) $this->nominal,
        ];
    }
}
