<?php

namespace Tests\Feature;

use App\Models\MetodePenarikan;
use App\Models\Nasabah;
use App\Models\PenarikanSaldo;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * GraceSprint2Test – P-16 CRUD Penarikan Saldo
 * Gracia Gebriella Sianturi – 102022400331
 */
class GraceSprint2Test extends TestCase
{
    use RefreshDatabase;

    private Nasabah $nasabah;
    private MetodePenarikan $metode;

    protected function setUp(): void
    {
        parent::setUp();

        $admin = Nasabah::create([
            'nama'     => 'Admin Gracia',
            'email'    => 'admin.p16@ecobank.test',
            'password' => bcrypt('password'),
            'role'     => 'Admin',
            'status'   => 'Aktif',
        ]);

        $this->actingAs($admin);

        $this->nasabah = Nasabah::create([
            'nama'   => 'Budi Santoso',
            'email'  => 'budi.p16@ecobank.test',
            'role'   => 'Nasabah',
            'status' => 'Aktif',
            'nik'    => '3201010101010001',
            'alamat' => 'Jl. Merdeka No.1',
            'no_hp'  => '081234567890',
            'rw'     => '001',
            'saldo'  => 500000,
        ]);

        $this->metode = MetodePenarikan::create([
            'nama_metode'  => 'Transfer Bank BCA',
            'kategori'     => 'transfer',
            'minimal_tarik'=> 50000,
            'status_aktif' => true,
        ]);
    }

    // C: Nasabah ajukan penarikan berhasil
    public function test_p16_ajukan_penarikan_berhasil(): void
    {
        $response = $this->post(route('admin.penarikan-saldo.store'), [
            'nasabah_id'          => $this->nasabah->id,
            'metode_penarikan_id' => $this->metode->id,
            'jumlah'              => 100000,
            'catatan'             => 'Penarikan untuk kebutuhan bulanan',
        ]);

        $response->assertRedirect(route('admin.penarikan-saldo.index'));
        $this->assertDatabaseHas('penarikan_saldo', [
            'nasabah_id' => $this->nasabah->id,
            'jumlah'     => 100000,
            'status'     => 'diajukan',
        ]);
    }

    // C: Gagal jika saldo tidak cukup
    public function test_p16_ajukan_gagal_saldo_tidak_cukup(): void
    {
        $response = $this->post(route('admin.penarikan-saldo.store'), [
            'nasabah_id'          => $this->nasabah->id,
            'metode_penarikan_id' => $this->metode->id,
            'jumlah'              => 999999,
        ]);

        $response->assertSessionHasErrors('jumlah');
        $this->assertDatabaseMissing('penarikan_saldo', ['nasabah_id' => $this->nasabah->id]);
    }

    // C: Gagal jika di bawah minimal penarikan
    public function test_p16_ajukan_gagal_dibawah_minimal(): void
    {
        $response = $this->post(route('admin.penarikan-saldo.store'), [
            'nasabah_id'          => $this->nasabah->id,
            'metode_penarikan_id' => $this->metode->id,
            'jumlah'              => 10000, // minimal 50000
        ]);

        $response->assertSessionHasErrors('jumlah');
    }

    // R: Daftar penarikan tampil
    public function test_p16_read_daftar_penarikan(): void
    {
        PenarikanSaldo::create([
            'nasabah_id'          => $this->nasabah->id,
            'metode_penarikan_id' => $this->metode->id,
            'jumlah'              => 100000,
            'status'              => 'diajukan',
        ]);

        $response = $this->get(route('admin.penarikan-saldo.index'));
        $response->assertOk();
        $response->assertSee('Budi Santoso');
    }

    // R: Filter daftar berdasarkan status
    public function test_p16_read_filter_status(): void
    {
        PenarikanSaldo::create([
            'nasabah_id'          => $this->nasabah->id,
            'metode_penarikan_id' => $this->metode->id,
            'jumlah'              => 100000,
            'status'              => 'disetujui',
        ]);

        $response = $this->get(route('admin.penarikan-saldo.index', ['status' => 'disetujui']));
        $response->assertOk();
        $response->assertSee('Budi Santoso');
    }

    // U: Petugas ubah status ke selesai → saldo nasabah berkurang
    public function test_p16_update_status_selesai_saldo_berkurang(): void
    {
        $penarikan = PenarikanSaldo::create([
            'nasabah_id'          => $this->nasabah->id,
            'metode_penarikan_id' => $this->metode->id,
            'jumlah'              => 100000,
            'status'              => 'diajukan',
        ]);

        $response = $this->put(route('admin.penarikan-saldo.update', $penarikan), [
            'status'  => 'selesai',
            'catatan' => 'Sudah ditransfer',
        ]);

        $response->assertRedirect(route('admin.penarikan-saldo.show', $penarikan));
        $this->assertEquals('selesai', $penarikan->fresh()->status);
        $this->assertEquals(400000, $this->nasabah->fresh()->saldo); // 500000 - 100000
    }

    // U: Ubah status ke ditolak (saldo tidak berubah)
    public function test_p16_update_status_ditolak_saldo_tidak_berubah(): void
    {
        $penarikan = PenarikanSaldo::create([
            'nasabah_id'          => $this->nasabah->id,
            'metode_penarikan_id' => $this->metode->id,
            'jumlah'              => 100000,
            'status'              => 'diajukan',
        ]);

        $this->put(route('admin.penarikan-saldo.update', $penarikan), [
            'status'  => 'ditolak',
            'catatan' => 'Data tidak valid',
        ]);

        $this->assertEquals('ditolak', $penarikan->fresh()->status);
        $this->assertEquals(500000, $this->nasabah->fresh()->saldo); // saldo tidak berubah
    }

    // D: Batalkan pengajuan (status diajukan)
    public function test_p16_batalkan_pengajuan_berhasil(): void
    {
        $penarikan = PenarikanSaldo::create([
            'nasabah_id'          => $this->nasabah->id,
            'metode_penarikan_id' => $this->metode->id,
            'jumlah'              => 100000,
            'status'              => 'diajukan',
        ]);

        $response = $this->delete(route('admin.penarikan-saldo.destroy', $penarikan));

        $response->assertRedirect(route('admin.penarikan-saldo.index'));
        $this->assertDatabaseMissing('penarikan_saldo', ['id' => $penarikan->id]);
    }

    // D: Gagal batalkan jika status bukan diajukan
    public function test_p16_batalkan_gagal_status_bukan_diajukan(): void
    {
        $penarikan = PenarikanSaldo::create([
            'nasabah_id'          => $this->nasabah->id,
            'metode_penarikan_id' => $this->metode->id,
            'jumlah'              => 100000,
            'status'              => 'selesai',
        ]);

        $this->delete(route('admin.penarikan-saldo.destroy', $penarikan));

        $this->assertDatabaseHas('penarikan_saldo', ['id' => $penarikan->id]); // masih ada
    }

    // Gagal ajukan jika metode penarikan nonaktif
    public function test_p16_gagal_jika_metode_penarikan_nonaktif(): void
    {
        $metodeNonaktif = MetodePenarikan::create([
            'nama_metode'   => 'Loket Tutup',
            'kategori'      => 'tunai',
            'minimal_tarik' => 10000,
            'status_aktif'  => false,
        ]);

        $response = $this->post(route('admin.penarikan-saldo.store'), [
            'nasabah_id'          => $this->nasabah->id,
            'metode_penarikan_id' => $metodeNonaktif->id,
            'jumlah'              => 50000,
        ]);

        $response->assertSessionHasErrors('jumlah');
        $this->assertDatabaseMissing('penarikan_saldo', ['metode_penarikan_id' => $metodeNonaktif->id]);
    }

    // Nasabah ajukan dan lihat riwayat penarikan milik sendiri
    public function test_p16_nasabah_ajukan_dan_lihat_riwayat_penarikan_sendiri(): void
    {
        $nasabahLain = Nasabah::create([
            'nama'   => 'Rina Tetangga',
            'email'  => 'rina.p16@ecobank.test',
            'role'   => 'Nasabah',
            'status' => 'Aktif',
            'saldo'  => 300000,
        ]);

        PenarikanSaldo::create([
            'nasabah_id'          => $nasabahLain->id,
            'metode_penarikan_id' => $this->metode->id,
            'jumlah'              => 175000,
            'status'              => 'diajukan',
            'catatan'             => 'Milik Rina',
        ]);

        $this->actingAs($this->nasabah);

        $storeResponse = $this->post(route('penarikan-saldo.public.store'), [
            'metode_penarikan_id' => $this->metode->id,
            'jumlah'              => 125000,
            'catatan'             => 'Tarik rekening pribadi',
        ]);
        $storeResponse->assertRedirect(route('penarikan-saldo.public'));

        $this->assertDatabaseHas('penarikan_saldo', [
            'nasabah_id' => $this->nasabah->id,
            'jumlah'     => 125000,
            'status'     => 'diajukan',
        ]);

        $indexResponse = $this->get(route('penarikan-saldo.public'));
        $indexResponse->assertOk();
        $indexResponse->assertSee('125.000');
        $indexResponse->assertDontSee('Milik Rina');
    }

    // Nasabah batalkan pengajuan milik sendiri saat status diajukan
    public function test_p16_nasabah_batalkan_pengajuan_sendiri(): void
    {
        $penarikan = PenarikanSaldo::create([
            'nasabah_id'          => $this->nasabah->id,
            'metode_penarikan_id' => $this->metode->id,
            'jumlah'              => 80000,
            'status'              => 'diajukan',
        ]);

        $this->actingAs($this->nasabah);

        $response = $this->delete(route('penarikan-saldo.public.destroy', $penarikan));
        $response->assertRedirect(route('penarikan-saldo.public'));
        $this->assertDatabaseMissing('penarikan_saldo', ['id' => $penarikan->id]);
    }

    // Nasabah dilarang mengakses detail/batal milik nasabah lain maupun panel admin
    public function test_p16_nasabah_dilarang_akses_milik_nasabah_lain_dan_panel_admin(): void
    {
        $nasabahLain = Nasabah::create([
            'nama'   => 'Dewi Lain',
            'email'  => 'dewi.p16@ecobank.test',
            'role'   => 'Nasabah',
            'status' => 'Aktif',
            'saldo'  => 200000,
        ]);

        $penarikanLain = PenarikanSaldo::create([
            'nasabah_id'          => $nasabahLain->id,
            'metode_penarikan_id' => $this->metode->id,
            'jumlah'              => 60000,
            'status'              => 'diajukan',
        ]);

        $this->actingAs($this->nasabah);

        $this->get(route('penarikan-saldo.public.show', $penarikanLain))->assertStatus(403);
        $this->delete(route('penarikan-saldo.public.destroy', $penarikanLain))->assertStatus(403);
        $this->get(route('admin.penarikan-saldo.index'))->assertStatus(403);
    }

    // Seeder PenarikanSaldoSeeder mengisi data contoh tanpa error
    public function test_p16_seeder_penarikan_saldo_berhasil(): void
    {
        $this->seed(\Database\Seeders\DatabaseSeeder::class);

        $this->assertGreaterThanOrEqual(4, PenarikanSaldo::count());
        $this->assertDatabaseHas('penarikan_saldo', ['status' => 'diajukan']);
        $this->assertDatabaseHas('penarikan_saldo', ['status' => 'selesai']);
    }

    public function test_p16_admin_edit_detail_pengajuan_disetujui_dan_kunci_saat_selesai(): void
    {
        $metodeLain = MetodePenarikan::create([
            'nama_metode'   => 'Kasir Tunai Edit',
            'kategori'      => 'tunai',
            'minimal_tarik' => 10000,
            'status_aktif'  => true,
        ]);

        $metodeNonaktif = MetodePenarikan::create([
            'nama_metode'   => 'Metode Mati',
            'kategori'      => 'ewallet',
            'minimal_tarik' => 10000,
            'status_aktif'  => false,
        ]);

        $item = PenarikanSaldo::create([
            'nasabah_id'          => $this->nasabah->id,
            'metode_penarikan_id' => $this->metode->id,
            'jumlah'              => 30000,
            'status'              => 'disetujui',
        ]);


        $this->get(route('admin.penarikan-saldo.index'))
            ->assertOk()
            ->assertSee('Edit');

        $this->get(route('admin.penarikan-saldo.edit', $item))
            ->assertOk()
            ->assertSee('name="jumlah"', false)
            ->assertSee('name="metode_penarikan_id"', false);

        $this->put(route('admin.penarikan-saldo.update', $item), [
            'metode_penarikan_id' => $metodeNonaktif->id,
            'jumlah'              => 50000,
            'status'              => 'disetujui',
        ])->assertSessionHasErrors('metode_penarikan_id');

        $this->put(route('admin.penarikan-saldo.update', $item), [
            'metode_penarikan_id' => $metodeLain->id,
            'jumlah'              => 5000,
            'status'              => 'disetujui',
        ])->assertSessionHasErrors('jumlah');

        $this->put(route('admin.penarikan-saldo.update', $item), [
            'metode_penarikan_id' => $metodeLain->id,
            'jumlah'              => 999999,
            'status'              => 'disetujui',
        ])->assertSessionHasErrors('jumlah');

        $this->put(route('admin.penarikan-saldo.update', $item), [
            'metode_penarikan_id' => $metodeLain->id,
            'jumlah'              => 45000,
            'status'              => 'disetujui',
            'catatan'             => 'Revisi nominal oleh admin',
        ])->assertRedirect(route('admin.penarikan-saldo.show', $item));

        $item->refresh();
        $this->assertEquals(45000, (float) $item->jumlah);
        $this->assertEquals($metodeLain->id, $item->metode_penarikan_id);
        $this->assertEquals('disetujui', $item->status);

        $this->put(route('admin.penarikan-saldo.update', $item), [
            'metode_penarikan_id' => $metodeLain->id,
            'jumlah'              => 45000,
            'status'              => 'selesai',
            'catatan'             => 'Sudah diserahkan',
        ])->assertRedirect(route('admin.penarikan-saldo.show', $item));

        $this->assertEquals(455000, (float) $this->nasabah->fresh()->saldo);

        $this->put(route('admin.penarikan-saldo.update', $item), [
            'metode_penarikan_id' => $this->metode->id,
            'jumlah'              => 60000,
            'status'              => 'selesai',
        ])->assertSessionHasErrors('jumlah');

        $this->assertEquals(45000, (float) $item->fresh()->jumlah);
        $this->assertEquals(455000, (float) $this->nasabah->fresh()->saldo);
    }
}
