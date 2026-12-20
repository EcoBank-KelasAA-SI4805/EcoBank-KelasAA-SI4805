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

    public function scopeFilter($query, array $filters = [])
    {
        $q = $filters['q'] ?? '';
        $kategori = $filters['kategori'] ?? '';
        $startDate = $filters['start_date'] ?? '';
        $endDate = $filters['end_date'] ?? '';

        if ($q !== '') {
            $query->where(function ($sub) use ($q) {
                $sub->where('keterangan', 'like', "%{$q}%")
                    ->orWhere('kategori', 'like', "%{$q}%");
            });
        }

        if ($kategori !== '' && $kategori !== 'Semua') {
            $query->where('kategori', $kategori);
        }

        if ($startDate !== '') {
            $query->whereDate('tanggal', '>=', $startDate);
        }

        if ($endDate !== '') {
            $query->whereDate('tanggal', '<=', $endDate);
        }

        return $query;
    }

    public function scopeBulanIni($query)
    {
        return $query->whereYear('tanggal', now()->year)
            ->whereMonth('tanggal', now()->month);
    }
}
