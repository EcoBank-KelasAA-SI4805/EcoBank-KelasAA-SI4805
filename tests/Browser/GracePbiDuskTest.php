<?php

namespace Tests\Browser;

use App\Models\MetodePenarikan;
use App\Models\PenarikanSaldo;
use App\Models\Reward;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class GracePbiDuskTest extends DuskTestCase
{
    public function test_p11_p12_kelola_katalog_reward_rekap_metode_dan_portal_nasabah(): void
    {
        $admin = $this->buatAdmin();
        $nasabah = $this->buatNasabahAkun(['saldo' => 300000]);
        $rewardNama = 'Botol Eco Dusk ' . uniqid();
        $metodeNama = 'Kasir Dusk ' . uniqid();

        $this->browse(function (Browser $browser) use ($admin, $nasabah, $rewardNama, $metodeNama) {
            $browser->loginAs($admin)
                ->visit('/admin/rewards/create')
                ->type('nama_reward', $rewardNama)
                ->type('poin_harga', '120')
                ->type('stok', '25')
                ->type('deskripsi', 'Hadiah ramah lingkungan')
                ->press('Simpan reward')
                ->waitForLocation('/admin/rewards')
                ->assertSee($rewardNama)
                ->visit('/admin/metode-penarikan/create')
                ->type('nama_metode', $metodeNama)
                ->select('kategori', 'tunai')
                ->type('minimal_tarik', '15000')
                ->type('deskripsi', 'Ambil langsung di kasir bank sampah')
                ->press('Simpan metode')
                ->waitForLocation('/admin/metode-penarikan')
                ->assertSee($metodeNama)
                ->visit('/admin/metode-penarikan/rekap')
                ->assertSee('Rekap Pencairan per Metode')
                ->assertSee($metodeNama)
                ->loginAs($nasabah)
                ->visit('/katalog-reward')
                ->assertSee($rewardNama)
                ->visit('/metode-penarikan')
                ->assertSee($metodeNama);
        });
    }

    public function test_p16_nasabah_ajukan_penarikan_dan_admin_edit_hingga_selesai(): void
    {
        $admin = $this->buatAdmin();
        $nasabah = $this->buatNasabahAkun(['saldo' => 500000]);
        $metode = MetodePenarikan::create([
            'nama_metode'   => 'Transfer Dusk ' . uniqid(),
            'kategori'      => 'transfer',
            'minimal_tarik' => 25000,
            'status_aktif'  => true,
        ]);

        $this->browse(function (Browser $browser) use ($admin, $nasabah, $metode) {
            $browser->loginAs($nasabah)
                ->visit('/penarikan-saldo/ajukan')
                ->select('metode_penarikan_id', (string) $metode->id)
                ->type('jumlah', '75000')
                ->type('catatan', 'Pengajuan Dusk ke BCA')
                ->press('Kirim Pengajuan')
                ->waitForLocation('/penarikan-saldo')
                ->assertSee('75.000')
                ->assertSee('Diajukan');

            $pengajuan = PenarikanSaldo::where('nasabah_id', $nasabah->id)->latest('id')->firstOrFail();

            $browser->loginAs($admin)
                ->visit("/admin/penarikan-saldo/{$pengajuan->id}/edit")
                ->assertSee('Edit Penarikan')
                ->type('jumlah', '100000')
                ->select('status', 'disetujui')
                ->type('catatan', 'Revisi nominal disetujui admin')
                ->press('Simpan Perubahan')
                ->waitForLocation("/admin/penarikan-saldo/{$pengajuan->id}")
                ->assertSee('100.000')
                ->assertSee('Disetujui')
                ->press('Selesaikan & Potong Saldo')
                ->waitForLocation("/admin/penarikan-saldo/{$pengajuan->id}")
                ->assertSee('Selesai')
                ->visit('/admin/penarikan-saldo/analitik')
                ->assertSee('Analitik Penarikan Saldo')
                ->visit('/admin/penarikan-saldo/log-aktivitas')
                ->assertSee('Audit Log Penarikan Saldo');
        });
    }

    public function test_p16_validasi_negatif_pengajuan_melebihi_saldo_di_browser(): void
    {
        $nasabah = $this->buatNasabahAkun(['saldo' => 50000]);
        $metode = MetodePenarikan::create([
            'nama_metode'   => 'Ewallet Dusk ' . uniqid(),
            'kategori'      => 'ewallet',
            'minimal_tarik' => 10000,
            'status_aktif'  => true,
        ]);

        $this->browse(function (Browser $browser) use ($nasabah, $metode) {
            $browser->loginAs($nasabah)
                ->visit('/penarikan-saldo/ajukan')
                ->select('metode_penarikan_id', (string) $metode->id)
                ->type('jumlah', '900000')
                ->press('Kirim Pengajuan')
                ->assertPathIs('/penarikan-saldo/ajukan')
                ->assertSee('tidak mencukupi');
        });
    }
}