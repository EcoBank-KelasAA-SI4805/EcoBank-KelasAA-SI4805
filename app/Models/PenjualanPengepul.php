<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PenjualanPengepul extends Model
{
    protected $table = 'penjualan_pengepul';

    protected $fillable = [
        'pengepul_id',
        'jenis_sampah_id',
        'petugas_id',
        'tanggal_penjualan',
        'berat_kg',
        'harga_jual_per_kg',
        'total_pendapatan',
        'catatan',
    ];

    protected $casts = [
        'tanggal_penjualan' => 'date',
        'berat_kg' => 'decimal:2',
        'harga_jual_per_kg' => 'decimal:2',
        'total_pendapatan' => 'decimal:2',
    ];

    public function pengepul(): BelongsTo
    {
        return $this->belongsTo(Pengepul::class, 'pengepul_id');
    }

    public function jenisSampah(): BelongsTo
    {
        return $this->belongsTo(JenisSampah::class, 'jenis_sampah_id');
    }

    public function petugas(): BelongsTo
    {
        return $this->belongsTo(Nasabah::class, 'petugas_id');
    }

    /**
     * Format baris transaksi untuk ekspor CSV (P-17)
     */
    public function toCsvRow(int $no): array
    {
        return [
            $no,
            $this->tanggal_penjualan?->format('Y-m-d') ?? $this->tanggal_penjualan,
            $this->pengepul->nama ?? '-',
            $this->jenisSampah->nama_jenis ?? '-',
            (float) $this->berat_kg,
            (float) $this->harga_jual_per_kg,
            (float) $this->total_pendapatan,
            $this->catatan ?? '-',
        ];
    }

    public function scopeFilter($query, array $filters = [])
    {
        $q = $filters['q'] ?? '';
        $pengepulId = $filters['pengepul_id'] ?? '';
        $jenisSampahId = $filters['jenis_sampah_id'] ?? '';
        $startDate = $filters['start_date'] ?? '';
        $endDate = $filters['end_date'] ?? '';

        if ($q !== '') {
            $query->where(function ($sub) use ($q) {
                $sub->where('catatan', 'like', "%{$q}%")
                    ->orWhereHas('pengepul', fn ($p) => $p->where('nama', 'like', "%{$q}%"))
                    ->orWhereHas('jenisSampah', fn ($j) => $j->where('nama_jenis', 'like', "%{$q}%"));
            });
        }

        if ($pengepulId !== '' && $pengepulId !== 'Semua') {
            $query->where('pengepul_id', $pengepulId);
        }

        if ($jenisSampahId !== '' && $jenisSampahId !== 'Semua') {
            $query->where('jenis_sampah_id', $jenisSampahId);
        }

        if ($startDate !== '') {
            $query->whereDate('tanggal_penjualan', '>=', $startDate);
        }

        if ($endDate !== '') {
            $query->whereDate('tanggal_penjualan', '<=', $endDate);
        }

        return $query;
    }

    public static function hitungTotal(float $beratKg, float $hargaPerKg): float
    {
        return round($beratKg * $hargaPerKg, 2);
    }
}
