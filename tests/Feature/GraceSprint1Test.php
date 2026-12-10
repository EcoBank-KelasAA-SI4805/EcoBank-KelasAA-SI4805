<?php

namespace Tests\Feature;

use App\Models\MetodePenarikan;
use App\Models\Nasabah;
use App\Models\Reward;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GraceSprint1Test extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $admin = Nasabah::create([
            'nama' => 'Admin Gracia',
            'email' => 'admin.gracia@ecobank.test',
            'password' => bcrypt('password'),
            'role' => 'Admin',
            'status' => 'Aktif',
        ]);

        $this->actingAs($admin);
    }

    /**
     * P-11: C - Tambah reward (nama, poin/harga, stok)
     */
    public function test_p11_create_reward_berhasil()
    {
        $payload = [
            'nama_reward' => 'Totebag Daur Ulang Kanvas',
            'poin_harga' => 150,
            'stok' => 20,
            'deskripsi' => 'Tas ramah lingkungan dari daur ulang',
            'status_aktif' => true,
        ];

        $response = $this->post(route('admin.rewards.store'), $payload);

        $response->assertRedirect(route('admin.rewards.index'));
        $this->assertDatabaseHas('rewards', [
            'nama_reward' => 'Totebag Daur Ulang Kanvas',
            'poin_harga' => 150,
            'stok' => 20,
            'status_aktif' => true,
        ]);
    }

    /**
     * P-11: R - Daftar reward + stok
     */
    public function test_p11_read_daftar_reward()
    {
        $reward = Reward::create([
            'nama_reward' => 'Tumbler EcoBank',
            'poin_harga' => 250,
            'stok' => 15,
            'deskripsi' => 'Tumbler stainless',
            'status_aktif' => true,
        ]);

        $response = $this->get(route('admin.rewards.index'));

        $response->assertStatus(200);
        $response->assertSee('Tumbler EcoBank');
        $response->assertSee('250');
        $response->assertSee('15 unit');
    }

    /**
     * P-11: U - Ubah reward / tambah stok
     */
    public function test_p11_update_reward_dan_tambah_stok()
    {
        $reward = Reward::create([
            'nama_reward' => 'Komposter Mini',
            'poin_harga' => 500,
            'stok' => 5,
            'status_aktif' => true,
        ]);

        $updatePayload = [
            'nama_reward' => 'Komposter Mini Organik',
            'poin_harga' => 550,
            'stok' => 15, // Tambah stok dari 5 menjadi 15
            'deskripsi' => 'Pengolah sampah organik modern',
            'status_aktif' => true,
        ];

        $response = $this->put(route('admin.rewards.update', $reward), $updatePayload);

        $response->assertRedirect(route('admin.rewards.show', $reward));
        $this->assertDatabaseHas('rewards', [
            'id' => $reward->id,
            'nama_reward' => 'Komposter Mini Organik',
            'poin_harga' => 550,
            'stok' => 15,
        ]);
    }

    /**
     * P-11: D - Hapus reward
     */
    public function test_p11_delete_reward_berhasil()
    {
        $reward = Reward::create([
            'nama_reward' => 'Produk Dihapus',
            'poin_harga' => 100,
            'stok' => 2,
            'status_aktif' => true,
        ]);

        $response = $this->delete(route('admin.rewards.destroy', $reward));

        $response->assertRedirect(route('admin.rewards.index'));
        $this->assertDatabaseMissing('rewards', [
            'id' => $reward->id,
        ]);
    }

    /**
     * P-12: C - Tambah metode (tunai, transfer, e-wallet) + minimal tarik
     */
    public function test_p12_create_metode_penarikan_berhasil()
    {
        $payload = [
            'nama_metode' => 'Transfer Bank BCA',
            'kategori' => 'transfer',
            'minimal_tarik' => 25000,
            'deskripsi' => 'Pencairan ke rekening BCA',
            'status_aktif' => true,
        ];

        $response = $this->post(route('admin.metode-penarikan.store'), $payload);

        $response->assertRedirect(route('admin.metode-penarikan.index'));
        $this->assertDatabaseHas('metode_penarikans', [
            'nama_metode' => 'Transfer Bank BCA',
            'kategori' => 'transfer',
            'minimal_tarik' => 25000,
            'status_aktif' => true,
        ]);
    }

    /**
     * P-12: R - Daftar metode
     */
    public function test_p12_read_daftar_metode_penarikan()
    {
        MetodePenarikan::create([
            'nama_metode' => 'GoPay Dompet Digital',
            'kategori' => 'ewallet',
            'minimal_tarik' => 15000,
            'status_aktif' => true,
        ]);

        $response = $this->get(route('admin.metode-penarikan.index'));

        $response->assertStatus(200);
        $response->assertSee('GoPay Dompet Digital');
        $response->assertSee('E-Wallet');
        $response->assertSee('15.000');
    }

    /**
     * P-12: U - Ubah metode / aktif-nonaktif
     */
    public function test_p12_update_metode_dan_toggle_aktif_nonaktif()
    {
        $metode = MetodePenarikan::create([
            'nama_metode' => 'Tunai Kasir',
            'kategori' => 'tunai',
            'minimal_tarik' => 10000,
            'status_aktif' => true,
        ]);

        $updatePayload = [
            'nama_metode' => 'Tunai Kasir Drop Point Utama',
            'kategori' => 'tunai',
            'minimal_tarik' => 5000,
            'deskripsi' => 'Pengambilan tunai langsung',
            'status_aktif' => false, // Nonaktifkan
        ];

        $response = $this->put(route('admin.metode-penarikan.update', $metode), $updatePayload);

        $response->assertRedirect(route('admin.metode-penarikan.show', $metode));
        $this->assertDatabaseHas('metode_penarikans', [
            'id' => $metode->id,
            'nama_metode' => 'Tunai Kasir Drop Point Utama',
            'minimal_tarik' => 5000,
            'status_aktif' => false,
        ]);
    }

    /**
     * P-12: D - Hapus metode
     */
    public function test_p12_delete_metode_penarikan_berhasil()
    {
        $metode = MetodePenarikan::create([
            'nama_metode' => 'Metode Dihapus',
            'kategori' => 'tunai',
            'minimal_tarik' => 10000,
            'status_aktif' => true,
        ]);

        $response = $this->delete(route('admin.metode-penarikan.destroy', $metode));

        $response->assertRedirect(route('admin.metode-penarikan.index'));
        $this->assertDatabaseMissing('metode_penarikans', [
            'id' => $metode->id,
        ]);
    }

    /**
     * P-11: Filter status dan pencarian tidak membocorkan reward nonaktif
     */
    public function test_p11_filter_status_dan_pencarian_terkelompok()
    {
        Reward::create([
            'nama_reward' => 'Totebag Kanvas Hijau',
            'poin_harga' => 120,
            'stok' => 10,
            'deskripsi' => 'Tas belanja eco friendly',
            'status_aktif' => true,
        ]);

        Reward::create([
            'nama_reward' => 'Produk Arsip Lama',
            'poin_harga' => 200,
            'stok' => 0,
            'deskripsi' => 'Tas belanja eco friendly versi lama',
            'status_aktif' => false,
        ]);

        $response = $this->get(route('admin.rewards.index', [
            'q' => 'eco friendly',
            'status' => 'aktif',
        ]));

        $response->assertStatus(200);
        $response->assertSee('Totebag Kanvas Hijau');
        $response->assertDontSee('Produk Arsip Lama');

        $habisResponse = $this->get(route('admin.rewards.index', ['status' => 'habis']));
        $habisResponse->assertStatus(200);
        $habisResponse->assertSee('Produk Arsip Lama');
        $habisResponse->assertDontSee('Totebag Kanvas Hijau');
    }

    /**
     * P-11: Tambah stok cepat dan toggle status reward
     */
    public function test_p11_tambah_stok_cepat_dan_toggle_status()
    {
        $reward = Reward::create([
            'nama_reward' => 'Sabun Jelantah',
            'poin_harga' => 50,
            'stok' => 4,
            'status_aktif' => true,
        ]);

        $stockResponse = $this->patch(route('admin.rewards.tambah-stok', $reward), [
            'jumlah_stok' => 6,
        ]);
        $stockResponse->assertRedirect(route('admin.rewards.show', $reward));
        $this->assertDatabaseHas('rewards', [
            'id' => $reward->id,
            'stok' => 10,
        ]);

        $toggleResponse = $this->from(route('admin.rewards.index'))
            ->patch(route('admin.rewards.status', $reward));
        $toggleResponse->assertRedirect(route('admin.rewards.index'));
        $this->assertDatabaseHas('rewards', [
            'id' => $reward->id,
            'status_aktif' => false,
        ]);
    }

    /**
     * P-11: Nasabah dapat melihat katalog reward aktif dan dilarang akses panel admin
     */
    public function test_p11_katalog_reward_nasabah_dan_pembatasan_role()
    {
        $aktif = Reward::create([
            'nama_reward' => 'Botol Minum Bambu',
            'poin_harga' => 180,
            'stok' => 8,
            'status_aktif' => true,
        ]);

        $nonaktif = Reward::create([
            'nama_reward' => 'Reward Rahasia Nonaktif',
            'poin_harga' => 999,
            'stok' => 3,
            'status_aktif' => false,
        ]);

        $nasabah = Nasabah::create([
            'nama' => 'Siti Nasabah',
            'email' => 'siti.test@ecobank.test',
            'password' => bcrypt('password'),
            'role' => 'Nasabah',
            'status' => 'Aktif',
        ]);

        $this->actingAs($nasabah);

        $indexResponse = $this->get(route('rewards.public'));
        $indexResponse->assertStatus(200);
        $indexResponse->assertSee('Botol Minum Bambu');
        $indexResponse->assertDontSee('Reward Rahasia Nonaktif');

        $this->get(route('rewards.public.show', $aktif))->assertStatus(200);
        $this->get(route('rewards.public.show', $nonaktif))->assertStatus(404);
        $this->get(route('admin.rewards.index'))->assertStatus(403);
    }

    /**
     * P-12: Filter kategori, status, dan pencarian tidak membocorkan metode lain
     */
    public function test_p12_filter_kategori_status_dan_pencarian_terkelompok()
    {
        MetodePenarikan::create([
            'nama_metode' => 'Transfer Bank Mandiri',
            'kategori' => 'transfer',
            'minimal_tarik' => 25000,
            'deskripsi' => 'Pencairan cepat 1x24 jam',
            'status_aktif' => true,
        ]);

        MetodePenarikan::create([
            'nama_metode' => 'Tunai Loket Lama',
            'kategori' => 'tunai',
            'minimal_tarik' => 10000,
            'deskripsi' => 'Pencairan cepat di loket lama',
            'status_aktif' => false,
        ]);

        $response = $this->get(route('admin.metode-penarikan.index', [
            'q' => 'Pencairan cepat',
            'kategori' => 'transfer',
            'status' => 'aktif',
        ]));

        $response->assertStatus(200);
        $response->assertSee('Transfer Bank Mandiri');
        $response->assertDontSee('Tunai Loket Lama');
    }

    /**
     * P-12: Toggle status aktif/nonaktif metode penarikan dalam satu klik
     */
    public function test_p12_toggle_status_metode_penarikan()
    {
        $metode = MetodePenarikan::create([
            'nama_metode' => 'Dana E-Wallet',
            'kategori' => 'ewallet',
            'minimal_tarik' => 15000,
            'status_aktif' => true,
        ]);

        $response = $this->from(route('admin.metode-penarikan.index'))
            ->patch(route('admin.metode-penarikan.status', $metode));

        $response->assertRedirect(route('admin.metode-penarikan.index'));
        $this->assertDatabaseHas('metode_penarikans', [
            'id' => $metode->id,
            'status_aktif' => false,
        ]);
    }

    /**
     * P-12: Nasabah hanya melihat metode penarikan aktif dan ditolak akses panel admin
     */
    public function test_p12_metode_penarikan_nasabah_dan_pembatasan_role()
    {
        MetodePenarikan::create([
            'nama_metode' => 'OVO Dompet Digital',
            'kategori' => 'ewallet',
            'minimal_tarik' => 15000,
            'status_aktif' => true,
        ]);

        MetodePenarikan::create([
            'nama_metode' => 'Metode Nonaktif',
            'kategori' => 'tunai',
            'minimal_tarik' => 5000,
            'status_aktif' => false,
        ]);

        $nasabah = Nasabah::create([
            'nama' => 'Budi Nasabah Test',
            'email' => 'budi.p12@ecobank.test',
            'password' => bcrypt('password'),
            'role' => 'Nasabah',
            'status' => 'Aktif',
        ]);

        $this->actingAs($nasabah);

        $response = $this->get(route('metode-penarikan.public'));
        $response->assertStatus(200);
        $response->assertSee('OVO Dompet Digital');
        $response->assertDontSee('Metode Nonaktif');

        $this->get(route('admin.metode-penarikan.index'))->assertStatus(403);
    }

    /**
     * P-12: Admin dapat melihat rekap pencairan per metode penarikan
     */
    public function test_p12_admin_rekap_pencairan_per_metode()
    {
        $metode = MetodePenarikan::create([
            'nama_metode'   => 'Transfer Bank BNI',
            'kategori'      => 'transfer',
            'minimal_tarik' => 25000,
            'status_aktif'  => true,
        ]);

        $nasabah = Nasabah::create([
            'nama'   => 'Nasabah Rekap',
            'email'  => 'rekap@ecobank.test',
            'role'   => 'Nasabah',
            'status' => 'Aktif',
            'saldo'  => 300000,
        ]);

        \App\Models\PenarikanSaldo::create([
            'nasabah_id'          => $nasabah->id,
            'metode_penarikan_id' => $metode->id,
            'jumlah'              => 120000,
            'status'              => 'selesai',
        ]);

        $response = $this->get(route('admin.metode-penarikan.rekap'));
        $response->assertOk();
        $response->assertSee('Transfer Bank BNI');
        $response->assertSee('120.000');
    }

    /**
     * P-12: Nasabah dapat membuka detail metode aktif dan 404 untuk nonaktif
     */
    public function test_p12_nasabah_detail_metode_aktif_dan_nonaktif()
    {
        $aktif = MetodePenarikan::create([
            'nama_metode'   => 'LinkAja Eco',
            'kategori'      => 'ewallet',
            'minimal_tarik' => 10000,
            'status_aktif'  => true,
        ]);

        $nonaktif = MetodePenarikan::create([
            'nama_metode'   => 'Jalur Ditutup',
            'kategori'      => 'tunai',
            'minimal_tarik' => 10000,
            'status_aktif'  => false,
        ]);

        $nasabah = Nasabah::create([
            'nama'     => 'Nasabah Detail',
            'email'    => 'detail.p12@ecobank.test',
            'password' => bcrypt('password'),
            'role'     => 'Nasabah',
            'status'   => 'Aktif',
        ]);

        $this->actingAs($nasabah);

        $this->get(route('metode-penarikan.public.show', $aktif))
            ->assertOk()
            ->assertSee('LinkAja Eco');

        $this->get(route('metode-penarikan.public.show', $nonaktif))
            ->assertStatus(404);
    }

    /**
     * P-11 & P-12: Validasi FormRequest menolak input tidak valid
     */
    public function test_p11_p12_validasi_form_request()
    {
        $this->post(route('admin.rewards.store'), [
            'nama_reward' => '',
            'poin_harga'  => 0,
            'stok'        => -5,
        ])->assertSessionHasErrors(['nama_reward', 'poin_harga', 'stok']);

        $this->post(route('admin.metode-penarikan.store'), [
            'nama_metode'   => '',
            'kategori'      => 'kripto',
            'minimal_tarik' => -1000,
        ])->assertSessionHasErrors(['nama_metode', 'kategori', 'minimal_tarik']);
    }
}
