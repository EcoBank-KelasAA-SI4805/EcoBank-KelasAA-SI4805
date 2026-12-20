<?php

namespace Tests\Browser;

use App\Models\JenisSampah;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class KatalogHargaPromoTest extends DuskTestCase
{
    public function test_admin_crud_jenis_sampah_dan_ubah_harga(): void
    {
        $admin = $this->buatAdmin();
        $namaJenis = 'Botol PET Dusk ' . uniqid();

        $this->browse(function (Browser $browser) use ($admin, $namaJenis) {
            $browser->loginAs($admin)
                ->visit('/admin/jenis-sampah')
                ->clickLink('＋ Tambah jenis')
                ->assertPathIs('/admin/jenis-sampah/create')
                ->type('nama_jenis', $namaJenis)
                ->select('kategori', 'Plastik')
                ->type('harga_awal', '3000')
                ->press('Simpan jenis sampah')
                ->waitForLocation('/admin/jenis-sampah')
                ->assertSee('Jenis sampah berhasil ditambahkan.')
                ->assertSee($namaJenis);

            $jenis = JenisSampah::where('nama_jenis', $namaJenis)->firstOrFail();

            $browser->visit('/admin/jenis-sampah/' . $jenis->id . '/harga')
                ->assertSee('Ubah harga: ' . $namaJenis)
                ->type('harga_baru', '3500')
                ->press('Simpan harga')
                ->waitForLocation('/admin/jenis-sampah/' . $jenis->id)
                ->assertSee('Harga berhasil diperbarui dan berlaku untuk setoran berikutnya.')
                ->visit('/daftar-harga')
                ->assertSee('Daftar Harga Sampah')
                ->assertSee($namaJenis);
        });
    }

    public function test_petugas_ditolak_mengakses_manajemen_jenis_sampah(): void
    {
        $petugas = $this->buatPetugas();

        $this->browse(function (Browser $browser) use ($petugas) {
            $browser->loginAs($petugas)
                ->visit('/admin/jenis-sampah')
                ->assertSee('Akses Dibatasi');
        });
    }

    public function test_admin_crud_promo(): void
    {
        $admin = $this->buatAdmin();
        $jenis = JenisSampah::create([
            'nama_jenis'   => 'Kardus Promo Dusk ' . uniqid(),
            'kategori'     => 'Kertas',
            'satuan'       => 'kg',
            'harga_per_kg' => 2500,
            'status_aktif' => true,
        ]);

        $namaPromo = 'Promo Akhir Pekan ' . uniqid();
        $mulai = now()->toDateString();
        $selesai = now()->addDays(7)->toDateString();

        $this->browse(function (Browser $browser) use ($admin, $jenis, $namaPromo, $mulai, $selesai) {
            $browser->loginAs($admin)
                ->visit('/admin/promo')
                ->clickLink('+ Tambah Promo')
                ->assertPathIs('/admin/promo/create')
                ->type('nama', $namaPromo)
                ->select('id_jenis', (string) $jenis->id)
                ->select('tipe_bonus', 'persen')
                ->type('nilai_bonus', '10')
                ->script("
                    document.querySelector('input[name=\"tgl_mulai\"]').value = '{$mulai}';
                    document.querySelector('input[name=\"tgl_selesai\"]').value = '{$selesai}';
                ");

            $browser->press('Simpan Promo')
                ->waitForLocation('/admin/promo')
                ->assertSee('Promo berhasil ditambahkan.')
                ->assertSee($namaPromo);
        });
    }
}
