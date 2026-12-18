<?php

namespace Tests\Browser;

use App\Models\Nasabah;
use Illuminate\Support\Facades\Hash;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

/**
 * Laravel Dusk Browser Tests — PBI Renaldi (102022400120)
 * - Sprint 1: P-13 (SCRUM-20) CRUD Pengeluaran Operasional
 * - Sprint 1: P-14 (SCRUM-21) CRUD Pengumuman
 * - Sprint 2: P-17 (SCRUM-24) CRUD Penjualan ke Pengepul
 */
class RenaldiPbiTest extends DuskTestCase
{
    private function ensureAdmin(): Nasabah
    {
        return Nasabah::firstOrCreate(
            ['email' => 'admin@ecobank.test'],
            [
                'nama' => 'Renaldi Admin',
                'password' => Hash::make('password'),
                'role' => 'Admin',
                'status' => 'Aktif',
            ]
        );
    }

    /**
     * Sprint 1 · P-13 (SCRUM-20) — CRUD Pengeluaran Operasional
     */
    public function test_p13_admin_can_create_and_view_pengeluaran_operasional(): void
    {
        $admin = $this->ensureAdmin();
        $keteranganUnik = 'Pembelian karung dusk test ' . now()->timestamp;

        $this->browse(function (Browser $browser) use ($admin, $keteranganUnik) {
            $browser->loginAs($admin)
                ->visit('/admin/pengeluaran')
                ->assertSee('Pengeluaran Operasional')
                ->visit('/admin/pengeluaran/create')
                ->select('kategori', 'Operasional Kantor')
                ->type('nominal', '75000')
                ->type('keterangan', $keteranganUnik)
                ->click('.form-panel button[type="submit"]')
                ->waitForLocation('/admin/pengeluaran')
                ->assertPathIs('/admin/pengeluaran')
                ->assertSee($keteranganUnik)
                ->visit('/admin/pengeluaran/cetak')
                ->assertSee('Laporan Pengeluaran Operasional')
                ->assertSee($keteranganUnik);
        });
    }

    /**
     * Sprint 1 · P-14 (SCRUM-21) — CRUD Pengumuman
     */
    public function test_p14_admin_can_create_pinned_pengumuman_and_view_on_public_portal(): void
    {
        $admin = $this->ensureAdmin();
        $judulUnik = 'Pengumuman Dusk Test ' . now()->timestamp;

        $this->browse(function (Browser $browser) use ($admin, $judulUnik) {
            $browser->loginAs($admin)
                ->visit('/admin/pengumuman/create')
                ->type('judul', $judulUnik)
                ->select('kategori', 'Penting')
                ->check('is_pinned')
                ->type('isi', 'Ini adalah pengumuman hasil pengujian otomatis Laravel Dusk.')
                ->click('.form-panel button[type="submit"]')
                ->waitForLocation('/admin/pengumuman')
                ->assertPathIs('/admin/pengumuman')
                ->assertSee($judulUnik)
                ->visit('/pengumuman')
                ->assertSee($judulUnik);
        });
    }

    /**
     * Sprint 2 · P-17 (SCRUM-24) — CRUD Penjualan ke Pengepul
     */
    public function test_p17_admin_can_view_penjualan_pengepul_and_cetak_laporan(): void
    {
        $admin = $this->ensureAdmin();

        $this->browse(function (Browser $browser) use ($admin) {
            $browser->loginAs($admin)
                ->visit('/admin/penjualan')
                ->assertSee('Penjualan ke Pengepul')
                ->visit('/admin/penjualan/create')
                ->assertSee('Catat Penjualan ke Pengepul')
                ->visit('/admin/penjualan/cetak')
                ->assertSee('Laporan Penjualan ke Pengepul');
        });
    }
}
