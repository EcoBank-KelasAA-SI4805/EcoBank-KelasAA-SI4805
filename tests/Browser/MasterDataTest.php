<?php

namespace Tests\Browser;

use App\Models\DropPoint;
use App\Models\Nasabah;
use App\Models\Wilayah;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class MasterDataTest extends DuskTestCase
{
    public function test_dashboard_admin_dapat_diakses(): void
    {
        $admin = $this->buatAdmin();

        $this->browse(function (Browser $browser) use ($admin) {
            $browser->loginAs($admin)
                ->visit('/admin/dashboard')
                ->assertSee('Dashboard Utama')
                ->assertSee('Nasabah Terdaftar');
        });
    }

    public function test_crud_data_nasabah(): void
    {
        $admin = $this->buatAdmin();
        $nama = 'Nasabah Master Dusk ' . uniqid();
        $namaBaru = 'Nasabah Master Edit ' . uniqid();
        $nik = (string) random_int(1000000000000000, 9999999999999999);

        $this->browse(function (Browser $browser) use ($admin, $nama, $namaBaru, $nik) {
            $browser->loginAs($admin)
                ->visit('/admin/nasabah')
                ->clickLink('Tambah Nasabah Baru')
                ->assertPathIs('/admin/nasabah/create')
                ->type('nama', $nama)
                ->type('nik', $nik)
                ->type('no_hp', '081234567890')
                ->type('rw', '02')
                ->type('alamat', 'Jl. Melati No. 12')
                ->press('Simpan Nasabah Baru')
                ->waitForLocation('/admin/nasabah')
                ->assertSee('Data nasabah berhasil ditambahkan.')
                ->assertSee($nama);

            $nasabah = Nasabah::where('nik', $nik)->firstOrFail();

            $browser->visit('/admin/nasabah/' . $nasabah->id . '/edit')
                ->clear('nama')
                ->type('nama', $namaBaru)
                ->press('Perbarui Data Nasabah')
                ->waitForLocation('/admin/nasabah/' . $nasabah->id)
                ->assertSee('Data nasabah berhasil diperbarui.')
                ->assertSee($namaBaru)
                ->visit('/admin/nasabah')
                ->click("form[action\$=\"/admin/nasabah/{$nasabah->id}\"] button[type=\"submit\"]")
                ->acceptDialog()
                ->waitForText('Data nasabah berhasil dihapus.')
                ->assertDontSee($namaBaru);
        });
    }

    public function test_crud_drop_point(): void
    {
        $admin = $this->buatAdmin();
        $nama = 'Drop Point Dusk ' . uniqid();
        $namaBaru = 'Drop Point Edit ' . uniqid();

        $this->browse(function (Browser $browser) use ($admin, $nama, $namaBaru) {
            $browser->loginAs($admin)
                ->visit('/admin/drop-points')
                ->clickLink('Tambah Drop Point Baru')
                ->assertPathIs('/admin/drop-points/create')
                ->type('nama', $nama)
                ->type('jam_buka', 'Senin - Jumat 08:00 - 15:00')
                ->type('alamat', 'Jl. Anggrek No. 5')
                ->press('Simpan Drop Point Baru')
                ->waitForLocation('/admin/drop-points')
                ->assertSee('Lokasi drop point berhasil ditambahkan.')
                ->assertSee($nama);

            $dp = DropPoint::where('nama', $nama)->firstOrFail();

            $browser->visit('/admin/drop-points/' . $dp->id . '/edit')
                ->clear('nama')
                ->type('nama', $namaBaru)
                ->press('Perbarui Lokasi Drop Point')
                ->waitForLocation('/admin/drop-points/' . $dp->id)
                ->assertSee('Data lokasi berhasil diperbarui.')
                ->assertSee($namaBaru)
                ->visit('/admin/drop-points')
                ->click("form[action\$=\"/admin/drop-points/{$dp->id}\"] button[type=\"submit\"]")
                ->acceptDialog()
                ->waitForText('Lokasi drop point berhasil dihapus.')
                ->assertDontSee($namaBaru);
        });
    }

    public function test_crud_wilayah_dan_jadwal(): void
    {
        $admin = $this->buatAdmin();
        $petugas = $this->buatPetugas();
        $namaRw = 'RW' . random_int(10, 99) . uniqid();
        $tanggal = now()->addDays(3)->toDateString();

        $this->browse(function (Browser $browser) use ($admin, $petugas, $namaRw, $tanggal) {
            $browser->loginAs($admin)
                ->visit('/admin/wilayah')
                ->clickLink('Tambah Wilayah')
                ->assertPathIs('/admin/wilayah/create')
                ->type('nama_rw', $namaRw)
                ->type('kelurahan', 'Sukamaju')
                ->press('Simpan Wilayah Baru')
                ->waitForLocation('/admin/wilayah')
                ->assertSee('Wilayah berhasil ditambahkan.')
                ->assertSee($namaRw);

            $wilayah = Wilayah::where('nama_rw', $namaRw)->firstOrFail();

            $browser->visit('/admin/jadwal')
                ->clickLink('Buat Jadwal')
                ->assertPathIs('/admin/jadwal/create')
                ->script("document.querySelector('input[name=\"tanggal\"]').value = '{$tanggal}';");

            $browser->type('jam', '09:00')
                ->select('wilayah_id', (string) $wilayah->id)
                ->select('petugas_id', (string) $petugas->id)
                ->press('Simpan Jadwal Baru')
                ->waitForLocation('/admin/jadwal')
                ->assertSee('Jadwal pengumpulan berhasil dibuat.');
        });
    }

    public function test_crud_pengepul(): void
    {
        $admin = $this->buatAdmin();
        $nama = 'Pengepul Dusk ' . uniqid();

        $this->browse(function (Browser $browser) use ($admin, $nama) {
            $browser->loginAs($admin)
                ->visit('/admin/pengepul')
                ->clickLink('+ Tambah Pengepul')
                ->assertPathIs('/admin/pengepul/create')
                ->type('nama', $nama)
                ->type('kontak', '081234567891')
                ->type('alamat', 'Jl. Industri No. 7')
                ->type('jenis_dibeli', 'Plastik PET, Kardus')
                ->press('Tambah Data')
                ->waitForLocation('/admin/pengepul')
                ->assertSee('Data pengepul berhasil ditambahkan.')
                ->assertSee($nama);
        });
    }

    public function test_crud_kendaraan_pengangkut(): void
    {
        $admin = $this->buatAdmin();
        $nama = 'Truk EcoBank ' . uniqid();
        $nopol = 'D ' . random_int(1000, 9999) . ' AB';

        $this->browse(function (Browser $browser) use ($admin, $nama, $nopol) {
            $browser->loginAs($admin)
                ->visit('/admin/kendaraan')
                ->clickLink('+ Tambah Kendaraan Pengangkut')
                ->assertPathIs('/admin/kendaraan/create')
                ->type('nama', $nama)
                ->type('nomor_polisi', $nopol)
                ->type('jenis', 'Pickup Bak Terbuka')
                ->select('status', 'tersedia')
                ->press('Tambah Data')
                ->waitForLocation('/admin/kendaraan')
                ->assertSee('Kendaraan berhasil ditambahkan.')
                ->assertSee($nama);
        });
    }
}
