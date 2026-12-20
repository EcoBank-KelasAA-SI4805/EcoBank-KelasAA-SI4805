<?php

namespace Tests\Feature;

use App\Models\DetailSetoran;
use App\Models\JenisSampah;
use App\Models\MutasiStok;
use App\Models\Nasabah;
use App\Models\Setoran;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * DhafinSprint2Test – P-19 CRUD Inventaris Stok Gudang
 *
 * C : catat stok masuk/keluar manual (jenis, berat, alasan)
 * R : daftar stok per jenis + riwayat mutasi
 * U : penyesuaian stok (stok opname)
 * D : hapus catatan stok
 */
class DhafinSprint2Test extends TestCase
{
    use RefreshDatabase;

    private Nasabah $petugas;
    private JenisSampah $plastik;
    private JenisSampah $kardus;

    protected function setUp(): void
    {
        parent::setUp();

        $this->petugas = Nasabah::create([
            'nama' => 'Petugas Gudang',
            'email' => 'petugas.p19@ecobank.test',
            'password' => bcrypt('password'),
            'role' => 'Petugas',
            'status' => 'Aktif',
        ]);
        $this->actingAs($this->petugas);

        $this->plastik = JenisSampah::create([
            'nama_jenis' => 'Botol PET', 'kategori' => 'Plastik', 'satuan' => 'kg',
            'harga_per_kg' => 3000, 'status_aktif' => true,
        ]);
        $this->kardus = JenisSampah::create([
            'nama_jenis' => 'Kardus', 'kategori' => 'Kertas', 'satuan' => 'kg',
            'harga_per_kg' => 2000, 'status_aktif' => true,
        ]);
    }

    private function catat(string $tipe, float $berat, ?JenisSampah $jenis = null, string $alasan = 'Catatan uji')
    {
        return $this->post(route('admin.stok.store'), [
            'jenis_sampah_id' => ($jenis ?? $this->plastik)->id,
            'tipe' => $tipe,
            'berat' => $berat,
            'alasan' => $alasan,
            'tanggal' => now()->toDateString(),
        ]);
    }

    private function stok(?JenisSampah $jenis = null): float
    {
        return MutasiStok::stokSaatIni(($jenis ?? $this->plastik)->id);
    }

    // ============================== CREATE ==============================

    /** TC-P19-01: Catat stok masuk manual dengan jenis, berat, alasan valid */
    public function test_c01_catat_stok_masuk_berhasil(): void
    {
        $this->catat('masuk', 25.5, alasan: 'Stok titipan dari bank sampah unit RW 03')
            ->assertRedirect(route('admin.stok.show', $this->plastik))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('mutasi_stok', [
            'jenis_sampah_id' => $this->plastik->id,
            'tipe' => 'masuk',
            'berat' => 25.5,
            'perubahan' => 25.5,
            'alasan' => 'Stok titipan dari bank sampah unit RW 03',
            'dicatat_oleh' => $this->petugas->id,
        ]);
        $this->assertEquals(25.5, $this->stok());
    }

    /** TC-P19-02: Catat stok keluar manual mengurangi stok */
    public function test_c02_catat_stok_keluar_berhasil(): void
    {
        $this->catat('masuk', 40);
        $this->catat('keluar', 15.25, alasan: 'Dijual ke pengepul')->assertSessionHas('success');

        $this->assertDatabaseHas('mutasi_stok', [
            'tipe' => 'keluar', 'berat' => 15.25, 'perubahan' => -15.25,
            'stok_sebelum' => 40, 'stok_sesudah' => 24.75,
        ]);
        $this->assertEquals(24.75, $this->stok());
    }

    /** TC-P19-03: Stok keluar melebihi stok tersedia ditolak */
    public function test_c03_stok_keluar_melebihi_stok_ditolak(): void
    {
        $this->catat('masuk', 10);
        $this->catat('keluar', 10.01)->assertSessionHasErrors('berat');

        $this->assertDatabaseMissing('mutasi_stok', ['tipe' => 'keluar']);
        $this->assertEquals(10, $this->stok());
    }

    /** TC-P19-04: Field wajib (jenis, berat, alasan) kosong ditolak */
    public function test_c04_field_wajib_kosong_ditolak(): void
    {
        $this->post(route('admin.stok.store'), ['tipe' => 'masuk', 'tanggal' => now()->toDateString()])
            ->assertSessionHasErrors(['jenis_sampah_id', 'berat', 'alasan']);

        $this->assertDatabaseCount('mutasi_stok', 0);
    }

    /** TC-P19-05: Berat nol / negatif dan tipe tidak valid ditolak */
    public function test_c05_berat_tidak_valid_dan_tipe_tidak_valid_ditolak(): void
    {
        $this->catat('masuk', 0)->assertSessionHasErrors('berat');
        $this->catat('masuk', -5)->assertSessionHasErrors('berat');
        $this->catat('penyesuaian', 5)->assertSessionHasErrors('tipe');

        $this->assertDatabaseCount('mutasi_stok', 0);
    }

    /** TC-P19-06: Stok masuk ke jenis sampah nonaktif ditolak */
    public function test_c06_stok_masuk_jenis_nonaktif_ditolak(): void
    {
        $this->plastik->update(['status_aktif' => false]);
        $this->catat('masuk', 5)->assertSessionHasErrors('jenis_sampah_id');

        $this->assertDatabaseCount('mutasi_stok', 0);
    }

    // =============================== READ ===============================

    /** TC-P19-07: Daftar stok per jenis menampilkan stok terhitung (setoran + manual) */
    public function test_r01_daftar_stok_per_jenis(): void
    {
        // Setoran nasabah (P-15) otomatis menambah stok gudang
        $nasabah = Nasabah::create(['nama' => 'Siti', 'role' => 'Nasabah', 'status' => 'Aktif', 'nik' => '3201010101010019']);
        $setoran = Setoran::create(['nasabah_id' => $nasabah->id, 'tanggal' => now()->toDateString(), 'total_berat' => 20, 'total_rupiah' => 60000]);
        DetailSetoran::create(['setoran_id' => $setoran->id, 'jenis_sampah_id' => $this->plastik->id, 'berat' => 20, 'harga_per_kg' => 3000, 'subtotal' => 60000]);

        $this->catat('masuk', 5);
        $this->catat('keluar', 8);

        $this->get(route('admin.stok.index'))
            ->assertOk()
            ->assertViewIs('admin.stok.index')
            ->assertSee('Botol PET')
            ->assertSee('Kardus')
            ->assertSee('17,00 kg'); // 20 + 5 - 8

        $this->assertEquals(17, $this->stok());
        $this->assertEquals(0, $this->stok($this->kardus));
    }

    /** TC-P19-08: Riwayat mutasi tampil dan bisa difilter per tipe & jenis */
    public function test_r02_riwayat_mutasi_dan_filter(): void
    {
        $this->catat('masuk', 30, alasan: 'Masuk botol');
        $this->catat('keluar', 10, alasan: 'Keluar botol');
        $this->catat('masuk', 12, $this->kardus, 'Masuk kardus');

        $this->get(route('admin.stok.riwayat'))
            ->assertOk()
            ->assertSee('Masuk botol')->assertSee('Keluar botol')->assertSee('Masuk kardus');

        $this->get(route('admin.stok.riwayat', ['tipe' => 'keluar']))
            ->assertOk()
            ->assertSee('Keluar botol')->assertDontSee('Masuk botol');

        $this->get(route('admin.stok.riwayat', ['jenis_sampah_id' => $this->kardus->id]))
            ->assertOk()
            ->assertSee('Masuk kardus')->assertDontSee('Keluar botol');
    }

    /** TC-P19-09: Detail stok satu jenis menampilkan ringkasan & riwayatnya */
    public function test_r03_detail_stok_per_jenis(): void
    {
        $this->catat('masuk', 30, alasan: 'Masuk botol');
        $this->catat('masuk', 12, $this->kardus, 'Masuk kardus');

        $this->get(route('admin.stok.show', $this->plastik))
            ->assertOk()
            ->assertSee('Botol PET')
            ->assertSee('30,00')
            ->assertSee('Masuk botol')
            ->assertDontSee('Masuk kardus');
    }

    // ============================== UPDATE ==============================

    /** TC-P19-10: Stok opname dengan stok fisik lebih kecil → penyesuaian negatif */
    public function test_u01_opname_stok_fisik_lebih_kecil(): void
    {
        $this->catat('masuk', 50);

        $this->get(route('admin.stok.opname', $this->plastik))->assertOk()->assertSee('50,00 kg');

        $this->put(route('admin.stok.opname.update', $this->plastik), [
            'stok_fisik' => 47.5,
            'alasan' => 'Opname akhir bulan, susut kadar air',
            'tanggal' => now()->toDateString(),
        ])->assertRedirect(route('admin.stok.show', $this->plastik))->assertSessionHas('success');

        $this->assertDatabaseHas('mutasi_stok', [
            'tipe' => 'penyesuaian', 'berat' => 2.5, 'perubahan' => -2.5,
            'stok_sebelum' => 50, 'stok_sesudah' => 47.5, 'stok_fisik' => 47.5,
        ]);
        $this->assertEquals(47.5, $this->stok());
    }

    /** TC-P19-11: Stok opname dengan stok fisik lebih besar → penyesuaian positif */
    public function test_u02_opname_stok_fisik_lebih_besar(): void
    {
        $this->catat('masuk', 20);

        $this->put(route('admin.stok.opname.update', $this->plastik), [
            'stok_fisik' => 23,
            'alasan' => 'Ditemukan karung belum tercatat',
            'tanggal' => now()->toDateString(),
        ])->assertSessionHas('success');

        $this->assertDatabaseHas('mutasi_stok', ['tipe' => 'penyesuaian', 'perubahan' => 3]);
        $this->assertEquals(23, $this->stok());
    }

    /** TC-P19-12: Opname dengan stok fisik negatif atau tanpa alasan ditolak */
    public function test_u03_opname_tidak_valid_ditolak(): void
    {
        $this->catat('masuk', 20);

        $this->put(route('admin.stok.opname.update', $this->plastik), [
            'stok_fisik' => -1, 'alasan' => '', 'tanggal' => now()->toDateString(),
        ])->assertSessionHasErrors(['stok_fisik', 'alasan']);

        $this->assertDatabaseMissing('mutasi_stok', ['tipe' => 'penyesuaian']);
        $this->assertEquals(20, $this->stok());
    }

    // ============================== DELETE ==============================

    /** TC-P19-13: Hapus catatan stok → stok dihitung ulang */
    public function test_d01_hapus_catatan_stok(): void
    {
        $this->catat('masuk', 30);
        $this->catat('keluar', 10);
        $keluar = MutasiStok::where('tipe', 'keluar')->first();

        $this->from(route('admin.stok.riwayat'))
            ->delete(route('admin.stok.destroy', $keluar))
            ->assertRedirect(route('admin.stok.riwayat'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('mutasi_stok', ['id' => $keluar->id]);
        $this->assertEquals(30, $this->stok());
    }

    /** TC-P19-14: Hapus catatan masuk yang membuat stok negatif ditolak */
    public function test_d02_hapus_yang_membuat_stok_negatif_ditolak(): void
    {
        $this->catat('masuk', 30);
        $this->catat('keluar', 25);
        $masuk = MutasiStok::where('tipe', 'masuk')->first();

        $this->from(route('admin.stok.riwayat'))
            ->delete(route('admin.stok.destroy', $masuk))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('mutasi_stok', ['id' => $masuk->id]);
        $this->assertEquals(5, $this->stok());
    }

    // ============================== AKSES ===============================

    /** TC-P19-15: Nasabah & tamu tidak bisa mengakses inventaris gudang */
    public function test_akses_nasabah_dan_tamu_ditolak(): void
    {
        $nasabah = Nasabah::create([
            'nama' => 'Nasabah Biasa', 'email' => 'nasabah.p19@ecobank.test',
            'password' => bcrypt('password'), 'role' => 'Nasabah', 'status' => 'Aktif',
        ]);

        $this->actingAs($nasabah)->get(route('admin.stok.index'))->assertForbidden();

        auth()->logout();
        $this->get(route('admin.stok.index'))->assertRedirect(route('login'));
    }
}