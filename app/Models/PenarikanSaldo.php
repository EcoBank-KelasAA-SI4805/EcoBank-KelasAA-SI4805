<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PenarikanSaldo extends Model
{
    protected $table = 'penarikan_saldo';

    protected $fillable = [
        'nasabah_id',
        'metode_penarikan_id',
        'jumlah',
        'status',
        'catatan',
    ];

    protected $casts = [
        'jumlah' => 'decimal:2',
    ];

    public function nasabah(): BelongsTo
    {
        return $this->belongsTo(Nasabah::class);
    }

    public function metodePenarikan(): BelongsTo
    {
        return $this->belongsTo(MetodePenarikan::class, 'metode_penarikan_id');
    }

    public function statusLabel(): string
    {
        return match($this->status) {
            'diajukan'  => 'Diajukan',
            'disetujui' => 'Disetujui',
            'ditolak'   => 'Ditolak',
            'selesai'   => 'Selesai',
            default     => ucfirst($this->status),
        };
    }

    public function statusClass(): string
    {
        return match($this->status) {
            'diajukan'  => 'pending',
            'disetujui' => 'info',
            'ditolak'   => 'danger',
            'selesai'   => 'success',
            default     => '',
        };
    }

    public function bisaDibatalkan(): bool
    {
        return $this->status === 'diajukan';
    }

    public function bisaDiedit(): bool
    {
        return in_array($this->status, ['diajukan', 'disetujui'], true);
    }

    public function logs(): HasMany
    {
        return $this->hasMany(PenarikanSaldoLog::class, 'penarikan_saldo_id')->latest('id');
    }

    public function scopeFilterStatus($query, string $status)
    {
        if ($status === '') {
            return $query;
        }

        return $query->where('status', $status);
    }

    public function scopeCari($query, string $q)
    {
        if ($q === '') {
            return $query;
        }

        return $query->whereHas('nasabah', fn ($q2) =>
            $q2->where(fn ($sub) => $sub->where('nama', 'like', "%{$q}%")->orWhere('nik', 'like', "%{$q}%"))
        );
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
            $this->id,
            $this->created_at?->format('Y-m-d H:i'),
            $this->nasabah?->nama ?? '-',
            $this->nasabah?->nik ?? '-',
            $this->metodePenarikan?->nama_metode ?? '-',
            (int) $this->jumlah,
            $this->statusLabel(),
            $this->catatan ?: '-',
        ];
    }
}
