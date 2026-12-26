<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;


class MutasiStok extends Model
{
    protected $table = 'mutasi_stok';

    protected $fillable = [
        'jenis_sampah_id', 'tipe', 'berat', 'perubahan', 'stok_sebelum',
        'stok_sesudah', 'stok_fisik', 'alasan', 'tanggal', 'dicatat_oleh', 'penjualan_id',
    ];

    protected $casts = [
        'berat' => 'decimal:2',
        'perubahan' => 'decimal:2',
        'stok_sebelum' => 'decimal:2',
        'stok_sesudah' => 'decimal:2',
        'stok_fisik' => 'decimal:2',
        'tanggal' => 'date',
    ];

    public const TIPE_MASUK = 'masuk';
    public const TIPE_KELUAR = 'keluar';
    public const TIPE_PENYESUAIAN = 'penyesuaian';

    public const TIPE = [
        self::TIPE_MASUK => 'Stok Masuk',
        self::TIPE_KELUAR => 'Stok Keluar',
        self::TIPE_PENYESUAIAN => 'Penyesuaian (Opname)',
    ];

    public function jenisSampah(): BelongsTo
    {
        return $this->belongsTo(JenisSampah::class, 'jenis_sampah_id');
    }

    public function pencatat(): BelongsTo
    {
        return $this->belongsTo(Nasabah::class, 'dicatat_oleh');
    }

    public function getLabelTipeAttribute(): string
    {
        return self::TIPE[$this->tipe] ?? ucfirst($this->tipe);
    }

    /** Total berat masuk otomatis dari setoran nasabah (P-15) untuk satu jenis. */
    public static function beratDariSetoran(int $jenisSampahId): float
    {
        if (! Schema::hasTable('detail_setoran')) {
            return 0.0;
        }

        return (float) DB::table('detail_setoran')
            ->where('jenis_sampah_id', $jenisSampahId)
            ->sum('berat');
    }

    /** Stok gudang saat ini untuk satu jenis sampah (kg). */
    public static function stokSaatIni(int $jenisSampahId): float
    {
        $manual = (float) static::where('jenis_sampah_id', $jenisSampahId)->sum('perubahan');

        return round(static::beratDariSetoran($jenisSampahId) + $manual, 2);
    }

    /**
     * Ringkasan stok seluruh jenis sampah, dikunci per jenis_sampah_id:
     * [setoran, masuk, keluar, penyesuaian, stok, terakhir].
     */
    public static function ringkasanPerJenis(): Collection
    {
        $setoran = Schema::hasTable('detail_setoran')
            ? DB::table('detail_setoran')->select('jenis_sampah_id', DB::raw('SUM(berat) as total'))
                ->groupBy('jenis_sampah_id')->pluck('total', 'jenis_sampah_id')
            : collect();

        $mutasi = static::query()
            ->select('jenis_sampah_id')
            ->selectRaw("SUM(CASE WHEN tipe = 'masuk' THEN berat ELSE 0 END) as masuk")
            ->selectRaw("SUM(CASE WHEN tipe = 'keluar' THEN berat ELSE 0 END) as keluar")
            ->selectRaw("SUM(CASE WHEN tipe = 'penyesuaian' THEN perubahan ELSE 0 END) as penyesuaian")
            ->selectRaw('MAX(tanggal) as terakhir')
            ->groupBy('jenis_sampah_id')
            ->get()
            ->keyBy('jenis_sampah_id');

        $ids = $setoran->keys()->merge($mutasi->keys())->unique();

        return $ids->mapWithKeys(function ($id) use ($setoran, $mutasi) {
            $m = $mutasi->get($id);
            $s = (float) ($setoran[$id] ?? 0);
            $masuk = (float) ($m->masuk ?? 0);
            $keluar = (float) ($m->keluar ?? 0);
            $penyesuaian = (float) ($m->penyesuaian ?? 0);

            return [$id => [
                'setoran' => $s,
                'masuk' => $masuk,
                'keluar' => $keluar,
                'penyesuaian' => $penyesuaian,
                'stok' => round($s + $masuk - $keluar + $penyesuaian, 2),
                'terakhir' => $m->terakhir ?? null,
            ]];
        });
    }
}
