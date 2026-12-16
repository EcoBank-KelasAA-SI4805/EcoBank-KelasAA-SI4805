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
}