<?php

namespace Tests\Browser;

use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class RewardPenarikanKeuanganTest extends DuskTestCase
{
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
