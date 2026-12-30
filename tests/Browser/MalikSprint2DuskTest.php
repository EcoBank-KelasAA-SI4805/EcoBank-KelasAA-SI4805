<?php

namespace Tests\Browser;

use App\Models\JenisSampah;
use App\Models\Nasabah;
use App\Models\Setoran;
use Illuminate\Foundation\Testing\DatabaseTruncation;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

/**
 * MalikSprint2DuskTest – Laravel Dusk (browser test) P-15 CRUD Setoran Sampah
 * Muhamad Malik Zhafran Badarudin – 102022400354
 *
 * C: catat setoran lewat form -> total dihitung -> saldo nasabah bertambah
 * R: daftar + detail setoran, filter nasabah
 * U: koreksi berat -> total dan saldo dihitung ulang
 * D: hapus setoran -> saldo nasabah dikurangi balik
 */
class MalikSprint2DuskTest extends DuskTestCase
{
    use DatabaseTruncation;

    private Nasabah $petugas;
    private Nasabah $nasabah;
    private Nasabah $nasabahLain;
    private JenisSampah $plastik;
    private JenisSampah $kertas;

    protected function setUp(): void
    {
        parent::setUp();

        $this->petugas = Nasabah::create([
            'nama' => 'Petugas Malik',
            'email' => 'petugas.p15@ecobank.test',
            'password' => bcrypt('password'),
            'role' => 'Petugas',
            'status' => 'Aktif',
        ]);

        $this->nasabah = Nasabah::create([
            'nama' => 'Siti Aminah',
            'email' => 'siti.p15@ecobank.test',
            'password' => bcrypt('password'),
            'role' => 'Nasabah',
            'status' => 'Aktif',
            'nik' => '3201010101010015',
            'rw' => '005',
            'saldo' => 10000,
        ]);

        $this->nasabahLain = Nasabah::create([
            'nama' => 'Budi Santoso',
            'role' => 'Nasabah',
            'status' => 'Aktif',
            'nik' => '3201010101010016',
            'rw' => '007',
            'saldo' => 0,
        ]);

        $this->plastik = JenisSampah::create([
            'nama_jenis' => 'Botol PET', 'kategori' => 'Plastik', 'satuan' => 'kg',
            'harga_per_kg' => 3000, 'status_aktif' => true,
        ]);
        $this->kertas = JenisSampah::create([
            'nama_jenis' => 'Kardus', 'kategori' => 'Kertas', 'satuan' => 'kg',
            'harga_per_kg' => 2000, 'status_aktif' => true,
        ]);
    }

    /** Buat setoran langsung di database (untuk skenario R, U, D). */
    private function buatSetoran(Nasabah $nasabah, float $berat): Setoran
    {
        $total = $berat * 3000;

        $setoran = Setoran::create([
            'nasabah_id' => $nasabah->id,
            'petugas_id' => $this->petugas->id,
            'tanggal' => now()->toDateString(),
            'total_berat' => $berat,
            'total_rupiah' => $total,
        ]);
        $setoran->detail()->create([
            'jenis_sampah_id' => $this->plastik->id,
            'berat' => $berat,
            'harga_per_kg' => 3000,
            'subtotal' => $total,
        ]);
        $nasabah->increment('saldo', $total);

        return $setoran;
    }

    // FR-01 + P-15: petugas login lewat form lalu membuka menu setoran
    public function test_p15_dusk_petugas_login_dan_buka_menu_setoran(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/login')
                ->type('email', 'petugas.p15@ecobank.test')
                ->type('password', 'password')
                ->click('button[type=submit]')
                ->waitForLocation('/admin/dashboard')
                ->visit(route('admin.setoran.index'))
                ->assertSee('Setoran Sampah')
                ->assertSee('Riwayat Setoran')
                ->assertSee('Belum ada data setoran sampah.');
        });
    }

    // C: catat setoran 2 jenis -> estimasi total di form -> saldo bertambah
    public function test_p15_dusk_catat_setoran_menghitung_total_dan_menambah_saldo(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->loginAs($this->petugas)
                ->visit(route('admin.setoran.create'))
                ->assertSee('Catat Setoran Baru')
                ->select('nasabah_id', (string) $this->nasabah->id)
                ->select('items[0][jenis_sampah_id]', (string) $this->plastik->id)
                ->type('items[0][berat]', '2.5')
                ->assertSeeIn('#totalRupiah', 'Rp 7.500')
                ->click('#tambahItem')
                ->waitFor('select[name="items[1][jenis_sampah_id]"]')
                ->select('items[1][jenis_sampah_id]', (string) $this->kertas->id)
                ->type('items[1][berat]', '3')
                ->assertSeeIn('#totalRupiah', 'Rp 13.500')
                ->assertSeeIn('#totalBerat', '5,5 kg')
                ->press('Simpan Setoran')
                ->waitForText('Setoran berhasil dicatat')
                ->assertSee('Siti Aminah')
                ->assertSee('Botol PET')
                ->assertSee('Kardus')
                ->assertSee('Rp 13.500');
        });

        // saldo awal 10.000 + 13.500
        $this->assertEquals(23500, (float) $this->nasabah->fresh()->saldo);
        $this->assertDatabaseCount('detail_setoran', 2);
    }

    // C (validasi): form dikirim kosong -> pesan validasi server tampil, tidak ada data tersimpan
    public function test_p15_dusk_validasi_form_setoran_kosong(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->loginAs($this->petugas)
                ->visit(route('admin.setoran.create'))
                // matikan validasi HTML5 agar validasi di server (controller) yang diuji
                ->script("document.querySelectorAll('[required]').forEach(e => e.removeAttribute('required'));");

            $browser->press('Simpan Setoran')
                ->waitForText('Nasabah wajib dipilih.')
                ->assertSee('Jenis sampah wajib dipilih.')
                ->assertSee('Berat wajib diisi.')
                ->assertPathIs('/admin/setoran/create');
        });

        $this->assertDatabaseCount('setoran', 0);
    }

    // R: daftar setoran tampil dan bisa difilter per nasabah, lalu buka detail
    public function test_p15_dusk_daftar_filter_dan_detail_setoran(): void
    {
        $this->buatSetoran($this->nasabah, 2);
        $this->buatSetoran($this->nasabahLain, 4);

        $this->browse(function (Browser $browser) {
            $browser->loginAs($this->petugas)
                ->visit(route('admin.setoran.index'))
                ->assertSee('2 setoran ditemukan')
                ->assertSeeIn('.table-scroll tbody', 'Siti Aminah')
                ->assertSeeIn('.table-scroll tbody', 'Budi Santoso')
                ->select('nasabah_id', (string) $this->nasabah->id)
                ->press('Filter')
                ->waitForText('1 setoran ditemukan')
                ->assertSeeIn('.table-scroll tbody', 'Siti Aminah')
                ->assertDontSeeIn('.table-scroll tbody', 'Budi Santoso')
                ->clickLink('Detail')
                ->waitForText('DETAIL SETORAN')
                ->assertSee('Botol PET')
                ->assertSee('Rp 6.000');
        });
    }

    // U: koreksi berat -> total dan saldo dihitung ulang
    public function test_p15_dusk_koreksi_setoran_menghitung_ulang_total_dan_saldo(): void
    {
        $setoran = $this->buatSetoran($this->nasabah, 2); // Rp 6.000, saldo jadi 16.000

        $this->browse(function (Browser $browser) use ($setoran) {
            $browser->loginAs($this->petugas)
                ->visit(route('admin.setoran.show', $setoran))
                ->clickLink('Koreksi Setoran')
                ->waitForText('Koreksi Setoran #' . $setoran->id)
                ->clear('items[0][berat]')
                ->type('items[0][berat]', '5')
                ->assertSeeIn('#totalRupiah', 'Rp 15.000')
                ->press('Simpan Koreksi')
                ->waitForText('Setoran berhasil dikoreksi')
                ->assertSee('Rp 15.000');
        });

        // 16.000 - 6.000 + 15.000
        $this->assertEquals(25000, (float) $this->nasabah->fresh()->saldo);
        $this->assertEquals(15000, (float) $setoran->fresh()->total_rupiah);
    }

    // D: hapus setoran (dengan konfirmasi) -> saldo nasabah dikurangi balik
    public function test_p15_dusk_hapus_setoran_mengurangi_saldo(): void
    {
        $setoran = $this->buatSetoran($this->nasabah, 2); // saldo 16.000

        $this->browse(function (Browser $browser) {
            $browser->loginAs($this->petugas)
                ->visit(route('admin.setoran.index'))
                ->assertSee('1 setoran ditemukan')
                ->click('.table-scroll button.act-btn.delete')
                ->acceptDialog()
                ->waitForText('Setoran berhasil dihapus')
                ->assertSee('Belum ada data setoran sampah.');
        });

        $this->assertDatabaseMissing('setoran', ['id' => $setoran->id]);
        $this->assertEquals(10000, (float) $this->nasabah->fresh()->saldo);
    }

    // RBAC: nasabah tidak boleh membuka menu setoran
    public function test_p15_dusk_nasabah_tidak_bisa_akses_setoran(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->loginAs($this->nasabah)
                ->visit(route('admin.setoran.index'))
                ->assertSee('area manajemen operasional')
                ->assertDontSee('Riwayat Setoran');
        });
    }
}
