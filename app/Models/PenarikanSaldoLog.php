<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PenarikanSaldoLog extends Model
{
    protected $table = 'penarikan_saldo_logs';

    protected $fillable = [
        'penarikan_saldo_id',
        'diubah_oleh_id',
        'status_lama',
        'status_baru',
        'catatan',
    ];

    public function penarikanSaldo(): BelongsTo
    {
        return $this->belongsTo(PenarikanSaldo::class, 'penarikan_saldo_id');
    }

    public function diubahOleh(): BelongsTo
    {
        return $this->belongsTo(Nasabah::class, 'diubah_oleh_id');
    }

    public function labelStatus(?string $status): string
    {
        if ($status === null) {
            return 'Baru Dibuat';
        }

        return match ($status) {
            'diajukan'  => 'Diajukan',
            'disetujui' => 'Disetujui',
            'ditolak'   => 'Ditolak',
            'selesai'   => 'Selesai',
            default     => ucfirst($status),
        };
    }

    public function scopeFilterStatusBaru($query, string $status)
    {
        if ($status === '') {
            return $query;
        }

        return $query->where('status_baru', $status);
    }

    public function scopeCari($query, string $q)
    {
        if ($q === '') {
            return $query;
        }

        return $query->where(function ($sub) use ($q) {
            $sub->where('catatan', 'like', "%{$q}%")
                ->orWhereHas('penarikanSaldo.nasabah', fn ($q2) =>
                    $q2->where('nama', 'like', "%{$q}%")->orWhere('nik', 'like', "%{$q}%")
                )
                ->orWhereHas('diubahOleh', fn ($q3) =>
                    $q3->where('nama', 'like', "%{$q}%")
                );
        });
    }

    public function scopeFilterTanggal($query, string $dariTanggal, string $sampaiTanggal)
    {
        return $query
            ->when($dariTanggal !== '', fn ($q) => $q->whereDate('created_at', '>=', $dariTanggal))
            ->when($sampaiTanggal !== '', fn ($q) => $q->whereDate('created_at', '<=', $sampaiTanggal));
    }

    public function toCsvRow(int $no): array
    {
        return [
            $no,
            $this->created_at?->format('Y-m-d H:i:s'),
            $this->penarikan_saldo_id,
            $this->penarikanSaldo?->nasabah?->nama ?? '-',
            $this->labelStatus($this->status_lama),
            $this->labelStatus($this->status_baru),
            $this->diubahOleh?->nama ?? 'Sistem',
            $this->catatan ?: '-',
        ];
    }
}