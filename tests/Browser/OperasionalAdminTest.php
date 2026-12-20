<?php

namespace Tests\Browser;

use App\Models\Wilayah;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class OperasionalAdminTest extends DuskTestCase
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
        $nama = 'Nasabah Dusk ' . uniqid();
        $nik = (string) random_int(1000000000000000, 9999999999999999);

        $this->browse(function (Browser $browser) use ($admin, $nama, $nik) {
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
        });
    }

    public function test_crud_drop_point(): void
    {
        $admin = $this->buatAdmin();
        $nama = 'Drop Point Dusk ' . uniqid();

        $this->browse(function (Browser $browser) use ($admin, $nama) {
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
        });
    }

    public function test_crud_wilayah_dan_jadwal(): void
    {
        $admin = $this->buatAdmin();
        $petugas = $this->buatPetugas();
        $namaRw = 'RW' . random_int(10, 99) . uniqid();
        $wilayah = Wilayah::create(['nama_rw' => $namaRw, 'kelurahan' => 'Sukamaju']);
        $tanggal = now()->addDays(3)->toDateString();

        $this->browse(function (Browser $browser) use ($admin, $petugas, $wilayah, $tanggal) {
            $browser->loginAs($admin)
                ->visit('/admin/wilayah')
                ->assertSee($wilayah->nama_rw)
                ->visit('/admin/jadwal')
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

    public function test_crud_reward_dan_metode_penarikan(): void
    {
        $admin = $this->buatAdmin();
        $rewardNama = 'Reward Dusk ' . uniqid();
        $metodeNama = 'Metode Dusk ' . uniqid();

        $this->browse(function (Browser $browser) use ($admin, $rewardNama, $metodeNama) {
            $browser->loginAs($admin)
                ->visit('/admin/rewards')
                ->clickLink('＋ Tambah reward')
                ->assertPathIs('/admin/rewards/create')
                ->type('nama_reward', $rewardNama)
                ->type('poin_harga', '150')
                ->type('stok', '10')
                ->type('deskripsi', 'Deskripsi reward uji Dusk')
                ->press('Simpan reward')
                ->waitForLocation('/admin/rewards')
                ->assertSee('Reward baru berhasil ditambahkan ke katalog.')
                ->assertSee($rewardNama)
                ->visit('/admin/metode-penarikan')
                ->clickLink('＋ Tambah metode')
                ->assertPathIs('/admin/metode-penarikan/create')
                ->type('nama_metode', $metodeNama)
                ->select('kategori', 'transfer')
                ->type('minimal_tarik', '20000')
                ->type('deskripsi', 'Transfer bank uji Dusk')
                ->press('Simpan metode')
                ->waitForLocation('/admin/metode-penarikan')
                ->assertSee('Metode penarikan berhasil ditambahkan.')
                ->assertSee($metodeNama);
        });
    }

    public function test_pengeluaran_dan_pengumuman_publik(): void
    {
        $admin = $this->buatAdmin();
        $judul = 'Pengumuman Dusk ' . uniqid();
        $tanggal = now()->toDateString();

        $this->browse(function (Browser $browser) use ($admin, $judul, $tanggal) {
            $browser->loginAs($admin)
                ->visit('/admin/pengeluaran/create')
                ->script("document.querySelector('input[name=\"tanggal\"]').value = '{$tanggal}';");

            $browser->select('kategori', 'Operasional Kantor')
                ->type('nominal', '75000')
                ->type('keterangan', 'Beli alat kebersihan Dusk')
                ->press('Catat Pengeluaran')
                ->waitForLocation('/admin/pengeluaran')
                ->assertSee('Data pengeluaran operasional berhasil dicatat.')
                ->visit('/admin/pengumuman/create')
                ->type('judul', $judul)
                ->script("document.querySelector('input[name=\"tanggal_tayang\"]').value = '{$tanggal}';");

            $browser->type('isi', 'Isi pengumuman resmi hasil pengujian Dusk.')
                ->press('Terbitkan Pengumuman')
                ->waitForLocation('/admin/pengumuman')
                ->assertSee('Pengumuman berhasil diterbitkan.')
                ->visit('/pengumuman')
                ->assertSee('Papan Pengumuman Publik')
                ->assertSee($judul);
        });
    }
}
