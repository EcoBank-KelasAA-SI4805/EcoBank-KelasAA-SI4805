<?php

namespace Tests\Feature;

use App\Models\JenisSampah;
use App\Models\Kegiatan;
use App\Models\KendaraanPengangkut;
use App\Models\MetodePenarikan;
use App\Models\MutasiStok;
use App\Models\Nasabah;
use App\Models\PenarikanSaldo;
use App\Models\Pengepul;
use App\Models\PenjualanPengepul;
use App\Models\PenukaranReward;
use App\Models\Promo;
use App\Models\Reward;
use App\Models\Setoran;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Uji ulang DEF-001 sampai DEF-017 dari hasil UAT.
 */
class PerbaikanDefectUatTest extends TestCase
{
    use RefreshDatabase;

    private Nasabah $admin;
    private Nasabah $petugas;
    private Nasabah $nasabah;
    private JenisSampah $besi;
    private MetodePenarikan $metode;
    private Pengepul $pengepul;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = $this->buatAkun('Admin Uji', 'Admin');
        $this->petugas = $this->buatAkun('Petugas Uji', 'Petugas');
        $this->nasabah = $this->buatAkun('Nasabah Uji', 'Nasabah');
        $this->besi = JenisSampah::create([
            'nama_jenis' => 'Besi', 'kategori' => 'Logam', 'satuan' => 'kg',
            'harga_per_kg' => 3000, 'status_aktif' => true,
        ]);
        $this->metode = MetodePenarikan::create([
            'nama_metode' => 'Kasir', 'kategori' => 'tunai', 'minimal_tarik' => 10000, 'status_aktif' => true,
        ]);
        $this->pengepul = Pengepul::create([
            'nama' => 'CV Uji', 'kontak' => '0800', 'alamat' => 'Bandung', 'jenis_dibeli' => 'Logam',
        ]);

        $this->actingAs($this->admin);
    }

    private function buatAkun(string $nama, string $role, float $saldo = 0): Nasabah
    {
        return Nasabah::create([
            'nama' => $nama, 'email' => uniqid() . '@ecobank.test', 'password' => bcrypt('password'),
            'role' => $role, 'status' => 'Aktif', 'saldo' => $saldo,
        ])->fresh();
    }

    private function catatSetoran(float $berat, ?string $tanggal = null): Setoran
    {
        $this->post(route('admin.setoran.store'), [
            'nasabah_id' => $this->nasabah->id,
            'tanggal' => $tanggal ?? now()->toDateString(),
            'items' => [['jenis_sampah_id' => $this->besi->id, 'berat' => $berat]],
        ])->assertSessionHasNoErrors();

        return Setoran::latest('id')->firstOrFail();
    }

    private function dataPenjualan(float $berat): array
    {
        return [
            'pengepul_id' => $this->pengepul->id,
            'jenis_sampah_id' => $this->besi->id,
            'tanggal_penjualan' => now()->toDateString(),
            'berat_kg' => $berat,
            'harga_jual_per_kg' => 4000,
        ];
    }

    private function ajukan(float $jumlah, string $status = 'diajukan'): PenarikanSaldo
    {
        return PenarikanSaldo::create([
            'nasabah_id' => $this->nasabah->id,
            'metode_penarikan_id' => $this->metode->id,
            'jumlah' => $jumlah,
            'status' => $status,
        ]);
    }

    private function buatPromo(array $ubah = []): Promo
    {
        return Promo::create(array_merge([
            'nama' => 'Promo Besi', 'id_jenis' => $this->besi->id, 'tipe_bonus' => 'persen', 'nilai_bonus' => 10,
            'tgl_mulai' => now()->subDays(5)->toDateString(), 'tgl_selesai' => now()->addDays(5)->toDateString(),
        ], $ubah));
    }

    public function test_def001_akun_nonaktif_dikeluarkan_dari_halaman_nasabah(): void
    {
        $this->actingAs($this->nasabah)->get(route('penarikan-saldo.public'))->assertOk();

        $this->nasabah->update(['status' => 'Nonaktif']);

        $this->get(route('penarikan-saldo.public'))->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_def002_sidebar_memuat_promo_residu_dan_kegiatan_sesuai_role(): void
    {
        $menu = [route('jenis-residu.index'), route('residu.index'), route('kegiatan.index')];

        foreach ([route('admin.dashboard'), route('kegiatan.index')] as $halaman) {
            $response = $this->actingAs($this->admin)->get($halaman)->assertOk();
            foreach ([...$menu, route('admin.promo.index')] as $url) {
                $response->assertSee('href="' . $url . '"', false);
            }

            $response = $this->actingAs($this->petugas)->get($halaman)->assertOk();
            foreach ($menu as $url) {
                $response->assertSee('href="' . $url . '"', false);
            }
            $response->assertDontSee('href="' . route('admin.promo.index') . '"', false);
        }
    }

    public function test_def003_nasabah_dengan_saldo_atau_riwayat_tidak_bisa_dihapus(): void
    {
        $bersaldo = $this->buatAkun('Bersaldo', 'Nasabah', 5000);
        $this->delete(route('admin.nasabah.destroy', $bersaldo))->assertSessionHas('error');
        $this->assertModelExists($bersaldo);

        $this->ajukan(20000, 'ditolak');
        $this->delete(route('admin.nasabah.destroy', $this->nasabah))->assertSessionHas('error');
        $this->assertDatabaseCount('penarikan_saldo', 1);

        $kosong = $this->buatAkun('Kosong', 'Nasabah');
        $this->delete(route('admin.nasabah.destroy', $kosong))->assertSessionHas('success');
        $this->assertModelMissing($kosong);
    }

    public function test_def004_jenis_sampah_yang_dipakai_penjualan_atau_promo_tidak_bisa_dihapus(): void
    {
        $penjualan = PenjualanPengepul::create($this->dataPenjualan(5) + ['total_pendapatan' => 20000]);
        $this->delete(route('admin.jenis-sampah.destroy', $this->besi))->assertSessionHas('error');

        $penjualan->delete();
        $promo = $this->buatPromo();
        $this->delete(route('admin.jenis-sampah.destroy', $this->besi))->assertSessionHas('error');

        $promo->delete();
        $this->delete(route('admin.jenis-sampah.destroy', $this->besi))->assertSessionHas('success');
    }

    public function test_def005_bonus_promo_dihitung_di_setoran(): void
    {
        $this->buatPromo();
        $setoran = $this->catatSetoran(10);

        // 10 kg x (3.000 + 10%)
        $this->assertEquals(33000, (float) $setoran->total_rupiah);
        $this->assertEquals(300, (float) $setoran->detail->first()->bonus_per_kg);
        $this->assertEquals(33000, (float) $this->nasabah->fresh()->saldo);
        $this->get(route('admin.setoran.show', $setoran))->assertOk()->assertSee('+Rp 300');

        // Di luar periode promo
        $this->assertEquals(30000, (float) $this->catatSetoran(10, now()->subDays(10)->toDateString())->total_rupiah);

        // Bonus terbesar yang dipakai
        $this->buatPromo(['tipe_bonus' => 'rupiah', 'nilai_bonus' => 500]);
        $this->assertEquals(35000, (float) $this->catatSetoran(10)->total_rupiah);
    }

    public function test_def005_koreksi_setoran_memakai_bonus_saat_transaksi(): void
    {
        $promo = $this->buatPromo();
        $setoran = $this->catatSetoran(10);
        $promo->delete();

        $this->get(route('admin.setoran.edit', $setoran))->assertOk();
        $this->put(route('admin.setoran.update', $setoran), [
            'tanggal' => now()->toDateString(),
            'items' => [['jenis_sampah_id' => $this->besi->id, 'berat' => 5]],
        ])->assertSessionHasNoErrors();

        $this->assertEquals(16500, (float) $setoran->fresh()->total_rupiah);
    }

    public function test_def006_pengepul_dengan_riwayat_penjualan_tidak_bisa_dihapus(): void
    {
        PenjualanPengepul::create($this->dataPenjualan(5) + ['total_pendapatan' => 20000]);

        $this->delete(route('admin.pengepul.destroy', $this->pengepul))->assertSessionHas('error');
        $this->assertModelExists($this->pengepul);
    }

    public function test_def007_reward_yang_pernah_ditukar_tidak_bisa_dihapus(): void
    {
        $reward = Reward::create(['nama_reward' => 'Totebag', 'poin_harga' => 10, 'stok' => 5, 'status_aktif' => true]);
        PenukaranReward::create([
            'nasabah_id' => $this->nasabah->id, 'reward_id' => $reward->id, 'poin_dipakai' => 10, 'status' => 'diambil',
        ]);

        $this->delete(route('admin.rewards.destroy', $reward))->assertRedirect()->assertSessionHas('error');
        $this->assertModelExists($reward);
    }

    public function test_def008_metode_yang_sudah_dipakai_tidak_bisa_dihapus(): void
    {
        $this->ajukan(20000);

        $this->delete(route('admin.metode-penarikan.destroy', $this->metode))->assertRedirect()->assertSessionHas('error');
        $this->assertModelExists($this->metode);
    }

    public function test_def009_total_pengajuan_tidak_boleh_melebihi_saldo(): void
    {
        $this->nasabah->update(['saldo' => 150000]);
        $this->actingAs($this->nasabah);
        $data = ['metode_penarikan_id' => $this->metode->id, 'jumlah' => 100000];

        $this->post(route('penarikan-saldo.public.store'), $data)->assertSessionHasNoErrors();
        $this->post(route('penarikan-saldo.public.store'), $data)->assertSessionHasErrors('jumlah');
        $this->assertDatabaseCount('penarikan_saldo', 1);
        $this->get(route('penarikan-saldo.public.create'))->assertOk()->assertSee('50.000');

        // Menaikkan nominal lewat edit juga dibatasi.
        $kedua = $this->ajukan(50000);
        $this->actingAs($this->admin)->put(route('admin.penarikan-saldo.update', $kedua), [
            'metode_penarikan_id' => $this->metode->id, 'jumlah' => 60000, 'status' => 'diajukan',
        ])->assertSessionHasErrors('jumlah');
    }

    public function test_def010_status_akhir_tidak_bisa_diubah_dan_saldo_terpotong_sekali(): void
    {
        $this->nasabah->update(['saldo' => 150000]);
        $item = $this->ajukan(50000);

        $this->patch(route('admin.penarikan-saldo.selesaikan', $item))->assertSessionHas('success');
        foreach (['ditolak', 'diajukan', 'disetujui'] as $status) {
            $this->put(route('admin.penarikan-saldo.update', $item), ['status' => $status])->assertSessionHas('error');
        }
        $this->put(route('admin.penarikan-saldo.update', $item), ['status' => 'selesai']);

        $this->assertSame('selesai', $item->fresh()->status);
        $this->assertEquals(100000, (float) $this->nasabah->fresh()->saldo);
        $this->get(route('admin.penarikan-saldo.edit', $item))->assertOk()->assertDontSee('value="ditolak"', false);

        $ditolak = $this->ajukan(20000, 'ditolak');
        $this->put(route('admin.penarikan-saldo.update', $ditolak), ['status' => 'selesai'])->assertSessionHas('error');
        $this->assertEquals(100000, (float) $this->nasabah->fresh()->saldo);
    }

    public function test_def011_012_setoran_bisa_dijual_dan_penjualan_mengurangi_stok_gudang(): void
    {
        $this->catatSetoran(20);
        $this->get(route('admin.penjualan.create'))->assertOk()->assertSee('20,00 kg');

        $this->post(route('admin.penjualan.store'), $this->dataPenjualan(5))->assertSessionHasNoErrors();
        $penjualan = PenjualanPengepul::firstOrFail();
        $this->assertEquals(15, MutasiStok::stokSaatIni($this->besi->id));
        $this->get(route('admin.stok.index'))->assertOk()->assertSee('15,00');

        $this->post(route('admin.penjualan.store'), $this->dataPenjualan(16))->assertSessionHasErrors('berat_kg');
        $this->assertDatabaseCount('penjualan_pengepul', 1);

        $this->put(route('admin.penjualan.update', $penjualan), $this->dataPenjualan(20))->assertSessionHasNoErrors();
        $this->assertEquals(0, MutasiStok::stokSaatIni($this->besi->id));

        // Catatan stok milik penjualan tidak bisa dihapus dari menu Stok Gudang.
        $mutasi = MutasiStok::where('penjualan_id', $penjualan->id)->sole();
        $this->delete(route('admin.stok.destroy', $mutasi))->assertSessionHas('error');
        $this->get(route('admin.stok.riwayat'))->assertOk()->assertSee(route('admin.penjualan.show', $penjualan));

        $this->delete(route('admin.penjualan.destroy', $penjualan))->assertSessionHas('success');
        $this->assertEquals(20, MutasiStok::stokSaatIni($this->besi->id));
        $this->assertDatabaseCount('mutasi_stok', 0);
    }

    public function test_def011_setoran_yang_sampahnya_sudah_terjual_tidak_bisa_dihapus_atau_dikurangi(): void
    {
        $setoran = $this->catatSetoran(20);
        $this->post(route('admin.penjualan.store'), $this->dataPenjualan(15));

        $this->delete(route('admin.setoran.destroy', $setoran))->assertSessionHas('error');
        $this->put(route('admin.setoran.update', $setoran), [
            'tanggal' => now()->toDateString(),
            'items' => [['jenis_sampah_id' => $this->besi->id, 'berat' => 10]],
        ])->assertSessionHasErrors('items');

        $this->assertEquals(5, MutasiStok::stokSaatIni($this->besi->id));
        $this->assertEquals(60000, (float) $this->nasabah->fresh()->saldo);
        $this->assertSame(60, $this->nasabah->fresh()->poin);
    }

    public function test_def013_setoran_menambah_poin_dan_koreksi_menghitung_ulang(): void
    {
        $setoran = $this->catatSetoran(20.5); // Rp 61.500
        $this->assertSame(61, $this->nasabah->fresh()->poin);

        $this->put(route('admin.setoran.update', $setoran), [
            'tanggal' => now()->toDateString(),
            'items' => [['jenis_sampah_id' => $this->besi->id, 'berat' => 10]],
        ])->assertSessionHasNoErrors();
        $this->assertSame(30, $this->nasabah->fresh()->poin);

        // Poin sudah dipakai: setoran tidak bisa dihapus.
        $this->nasabah->fresh()->decrement('poin', 5);
        $this->delete(route('admin.setoran.destroy', $setoran))->assertSessionHas('error');
        $this->assertModelExists($setoran);

        $this->nasabah->fresh()->increment('poin', 5);
        $this->delete(route('admin.setoran.destroy', $setoran))->assertSessionHas('success');
        $this->assertSame(0, $this->nasabah->fresh()->poin);
    }

    public function test_def014_satuan_jenis_sampah_bisa_dipilih(): void
    {
        $this->get(route('admin.jenis-sampah.create'))->assertOk()->assertSee('name="satuan"', false);

        $data = ['nama_jenis' => 'Botol Kaca', 'kategori' => 'Kaca', 'harga_awal' => 500, 'satuan' => 'pcs', 'status_aktif' => 1];
        $this->post(route('admin.jenis-sampah.store'), ['satuan' => 'ton'] + $data)->assertSessionHasErrors('satuan');
        $this->post(route('admin.jenis-sampah.store'), $data)->assertSessionHasNoErrors();
        $this->assertDatabaseHas('jenis_sampah', ['nama_jenis' => 'Botol Kaca', 'satuan' => 'pcs']);

        // Jenis yang sudah dipakai tidak boleh ganti satuan.
        $this->catatSetoran(1);
        $this->put(route('admin.jenis-sampah.update', $this->besi), [
            'nama_jenis' => 'Besi', 'kategori' => 'Logam', 'satuan' => 'pcs', 'status_aktif' => 1,
        ])->assertSessionHasErrors('satuan');
    }

    public function test_def015_daftar_promo_menampilkan_status(): void
    {
        $this->assertSame('Aktif', $this->buatPromo(['tgl_selesai' => now()->toDateString()])->statusLabel());
        $this->buatPromo(['tgl_selesai' => now()->subDay()->toDateString()]);
        $this->buatPromo(['tgl_mulai' => now()->addDay()->toDateString()]);

        $this->get(route('admin.promo.index'))->assertOk()
            ->assertSee('>Aktif<', false)->assertSee('>Berakhir<', false)->assertSee('>Belum Mulai<', false);
    }

    public function test_def016_kapasitas_kendaraan_disimpan_dan_membatasi_muatan(): void
    {
        $this->post(route('admin.kendaraan.store'), [
            'nama' => 'Truk', 'nomor_polisi' => 'D 1 AA', 'jenis' => 'Truk', 'kapasitas_kg' => 1500, 'status' => 'tersedia',
        ])->assertSessionHasNoErrors();
        $truk = KendaraanPengangkut::firstOrFail();
        $this->get(route('admin.kendaraan.index'))->assertOk()->assertSee('1.500 kg');

        $data = [
            'id_pengepul' => $this->pengepul->id, 'id_kendaraan' => $truk->id, 'sopir' => 'Budi',
            'tanggal' => now()->toDateString(), 'status' => 'dijadwalkan',
        ];
        $this->post(route('admin.pengangkutan.store'), $data + ['muatan_kg' => 1501])->assertSessionHasErrors('muatan_kg');
        $this->post(route('admin.pengangkutan.store'), $data + ['muatan_kg' => 1500])->assertSessionHasNoErrors();
    }

    public function test_def017_hanya_nasabah_yang_bisa_jadi_peserta_kegiatan(): void
    {
        $kegiatan = Kegiatan::create([
            'judul' => 'Penyuluhan', 'tanggal' => now()->addDay()->toDateString(), 'lokasi' => 'Balai',
            'kuota' => 10, 'status' => 'dijadwalkan',
        ]);

        $this->actingAs($this->petugas)->get(route('kegiatan.show', $kegiatan))->assertOk()
            ->assertSee('<option value="' . $this->nasabah->id . '"', false)
            ->assertDontSee('<option value="' . $this->admin->id . '"', false);

        $this->post(route('peserta.store', $kegiatan), ['id_nasabah' => $this->admin->id])->assertSessionHasErrors('id_nasabah');
        $this->post(route('peserta.store', $kegiatan), ['id_nasabah' => $this->nasabah->id])->assertSessionHasNoErrors();
        $this->assertDatabaseCount('peserta', 1);
    }
}
