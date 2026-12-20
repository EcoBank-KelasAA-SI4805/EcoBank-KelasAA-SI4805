<?php

namespace Tests\Browser;

use App\Models\JenisResidu;
use App\Models\Residu;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class JenisResiduTest extends DuskTestCase
{
    private function buatJenisResidu(array $override = []): JenisResidu
    {
        return JenisResidu::create(array_merge([
            'nama'            => 'Residu Uji Dusk ' . uniqid(),
            'alasan'          => 'Tidak layak daur ulang karena kontaminasi',
            'cara_penanganan' => 'TPA',
            'biaya_per_kg'    => 2000,
        ], $override));
    }

    public function test_melihat_daftar_dan_filter_jenis_residu(): void
    {
        $admin = $this->buatAdmin();
        $tpa = $this->buatJenisResidu(['nama' => 'Popok Dusk TPA ' . uniqid(), 'cara_penanganan' => 'TPA']);
        $insinerasi = $this->buatJenisResidu(['nama' => 'Medis Dusk Ins ' . uniqid(), 'cara_penanganan' => 'insinerasi']);

        $this->browse(function (Browser $browser) use ($admin, $tpa, $insinerasi) {
            $browser->loginAs($admin)
                ->visit('/jenis-residu')
                ->assertSee('Master Jenis Residu')
                ->assertSee($tpa->nama)
                ->select('cara_penanganan', 'insinerasi')
                ->press('Filter')
                ->assertSee($insinerasi->nama)
                ->assertDontSee($tpa->nama);
        });
    }

    public function test_tambah_jenis_residu_baru(): void
    {
        $admin = $this->buatAdmin();
        $nama = 'Plastik Multilayer Dusk ' . uniqid();

        $this->browse(function (Browser $browser) use ($admin, $nama) {
            $browser->loginAs($admin)
                ->visit('/jenis-residu')
                ->clickLink('Tambah Jenis Residu')
                ->assertPathIs('/jenis-residu/create')
                ->type('nama', $nama)
                ->select('cara_penanganan', 'insinerasi')
                ->type('biaya_per_kg', '3500')
                ->type('alasan', 'Lapisan aluminium foil dan plastik menyatu')
                ->press('Simpan Jenis Residu')
                ->waitForLocation('/jenis-residu')
                ->assertSee('Jenis residu berhasil ditambahkan.')
                ->assertSee($nama);
        });
    }

    public function test_validasi_duplikat_nama_jenis_residu(): void
    {
        $admin = $this->buatAdmin();
        $nama = 'Residu Duplikat Dusk ' . uniqid();
        $this->buatJenisResidu(['nama' => $nama]);

        $this->browse(function (Browser $browser) use ($admin, $nama) {
            $browser->loginAs($admin)
                ->visit('/jenis-residu/create')
                ->type('nama', $nama)
                ->select('cara_penanganan', 'TPA')
                ->type('biaya_per_kg', '1500')
                ->type('alasan', 'Uji duplikasi nama')
                ->press('Simpan Jenis Residu')
                ->waitForText('Nama jenis residu sudah ada.')
                ->assertPathIs('/jenis-residu/create');
        });
    }

    public function test_detail_dan_edit_jenis_residu(): void
    {
        $admin = $this->buatAdmin();
        $jenis = $this->buatJenisResidu(['nama' => 'Jenis Awal Dusk ' . uniqid()]);
        $namaBaru = 'Jenis Terupdate Dusk ' . uniqid();

        $this->browse(function (Browser $browser) use ($admin, $jenis, $namaBaru) {
            $browser->loginAs($admin)
                ->visit('/jenis-residu/' . $jenis->id)
                ->assertSee($jenis->nama)
                ->assertSee($jenis->alasan)
                ->clickLink('Edit Jenis Residu')
                ->assertPathIs('/jenis-residu/' . $jenis->id . '/edit')
                ->clear('nama')
                ->type('nama', $namaBaru)
                ->select('cara_penanganan', 'lainnya')
                ->clear('biaya_per_kg')
                ->type('biaya_per_kg', '4200')
                ->clear('alasan')
                ->type('alasan', 'Alasan diperbarui lewat Dusk')
                ->press('Perbarui Jenis Residu')
                ->waitForLocation('/jenis-residu')
                ->assertSee('Jenis residu berhasil diperbarui.')
                ->assertSee($namaBaru);
        });
    }

    public function test_hapus_jenis_residu_belum_dipakai_berhasil(): void
    {
        $admin = $this->buatAdmin();
        $jenis = $this->buatJenisResidu(['nama' => 'Jenis Hapus Dusk ' . uniqid()]);

        $this->browse(function (Browser $browser) use ($admin, $jenis) {
            $browser->loginAs($admin)
                ->visit('/jenis-residu')
                ->assertSee($jenis->nama)
                ->click("form[action\$=\"/jenis-residu/{$jenis->id}\"] button[type=\"submit\"]")
                ->acceptDialog()
                ->waitForText('Jenis residu berhasil dihapus.')
                ->assertDontSee($jenis->nama);
        });
    }

    public function test_hapus_jenis_residu_yang_sudah_dipakai_ditolak(): void
    {
        $admin = $this->buatAdmin();
        $jenis = $this->buatJenisResidu(['nama' => 'Jenis Terpakai Dusk ' . uniqid()]);

        Residu::create([
            'tanggal'         => now()->toDateString(),
            'id_jenis_residu' => $jenis->id,
            'berat_kg'        => 5.0,
            'asal'            => 'RT 01 / RW 02',
            'biaya_per_kg'    => $jenis->biaya_per_kg,
            'total_biaya'     => 10000,
            'status'          => 'ditampung',
        ]);

        $this->browse(function (Browser $browser) use ($admin, $jenis) {
            $browser->loginAs($admin)
                ->visit('/jenis-residu')
                ->click("form[action\$=\"/jenis-residu/{$jenis->id}\"] button[type=\"submit\"]")
                ->acceptDialog()
                ->waitForText('Jenis residu tidak dapat dihapus karena sudah digunakan pada data residu.')
                ->assertSee($jenis->nama);
        });
    }
}
