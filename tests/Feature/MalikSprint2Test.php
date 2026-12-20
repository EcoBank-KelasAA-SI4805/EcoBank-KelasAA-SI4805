<?php

namespace Tests\Feature;

use App\Models\DetailSetoran;
use App\Models\JenisSampah;
use App\Models\Nasabah;
use App\Models\Setoran;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * MalikSprint2Test – P-15 CRUD Setoran Sampah
 * Muhamad Malik Zhafran Badarudin – 102022400354
 */
class MalikSprint2Test extends TestCase
{
    use RefreshDatabase;

    private Nasabah $petugas;
    private Nasabah $nasabah;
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
        $this->actingAs($this->petugas);

        $this->nasabah = Nasabah::create([
            'nama' => 'Siti Aminah',
            'role' => 'Nasabah',
            'status' => 'Aktif',
            'nik' => '3201010101010015',
            'rw' => '005',
            'saldo' => 10000,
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

    private function catatSetoran(array $items, string $tanggal = null): Setoran
    {
        $this->post(route('admin.setoran.store'), [
            'nasabah_id' => $this->nasabah->id,
            'tanggal' => $tanggal ?? now()->toDateString(),
            'items' => $items,
        ])->assertRedirect();

        return Setoran::latest('id')->firstOrFail();
    }

    // C: catat setoran -> total dihitung -> saldo bertambah
    public function test_p15_catat_setoran_menghitung_total_dan_menambah_saldo(): void
    {
        $setoran = $this->catatSetoran([
            ['jenis_sampah_id' => $this->plastik->id, 'berat' => 2.5],
            ['jenis_sampah_id' => $this->kertas->id, 'berat' => 4],
        ]);

        $this->assertEquals(6.5, (float) $setoran->total_berat);
        $this->assertEquals(15500, (float) $setoran->total_rupiah); // 2.5*3000 + 4*2000
        $this->assertEquals($this->petugas->id, $setoran->petugas_id);
        $this->assertCount(2, $setoran->detail);
        $this->assertEquals(25500, (float) $this->nasabah->fresh()->saldo);
    }

    public function test_p15_validasi_berat_dan_jenis_wajib(): void
    {
        $this->post(route('admin.setoran.store'), [
            'nasabah_id' => $this->nasabah->id,
            'tanggal' => now()->toDateString(),
            'items' => [['jenis_sampah_id' => '', 'berat' => 0]],
        ])->assertSessionHasErrors(['items.0.jenis_sampah_id', 'items.0.berat']);

        $this->assertDatabaseCount('setoran', 0);
        $this->assertEquals(10000, (float) $this->nasabah->fresh()->saldo);
    }

    public function test_p15_jenis_nonaktif_ditolak(): void
    {
        $this->plastik->update(['status_aktif' => false]);

        $this->post(route('admin.setoran.store'), [
            'nasabah_id' => $this->nasabah->id,
            'tanggal' => now()->toDateString(),
            'items' => [['jenis_sampah_id' => $this->plastik->id, 'berat' => 1]],
        ])->assertSessionHasErrors('items.0.jenis_sampah_id');

        $this->assertDatabaseCount('setoran', 0);
    }

    public function test_p15_harga_disalin_saat_transaksi(): void
    {
        $setoran = $this->catatSetoran([['jenis_sampah_id' => $this->plastik->id, 'berat' => 1]]);
        $this->plastik->update(['harga_per_kg' => 9000]);

        $this->assertEquals(3000, (float) $setoran->detail()->first()->harga_per_kg);
        // Jenis sampah yang sudah dipakai di setoran terdeteksi oleh P-03.
        $this->assertTrue($this->plastik->fresh()->sudahDipakai());
    }

    // R: daftar + filter tanggal/nasabah, detail
    public function test_p15_daftar_filter_dan_detail(): void
    {
        $lain = Nasabah::create(['nama' => 'Budi Lain', 'role' => 'Nasabah', 'status' => 'Aktif', 'nik' => '3201010101010016']);
        $s1 = $this->catatSetoran([['jenis_sampah_id' => $this->plastik->id, 'berat' => 1]], now()->subDays(5)->toDateString());
        $s2 = $this->catatSetoran([['jenis_sampah_id' => $this->kertas->id, 'berat' => 3]]);
        Setoran::create(['nasabah_id' => $lain->id, 'tanggal' => now(), 'total_berat' => 1, 'total_rupiah' => 1000]);

        $this->get(route('admin.setoran.index'))->assertOk()->assertSee('Siti Aminah')->assertSee('Budi Lain');

        $this->get(route('admin.setoran.index', ['nasabah_id' => $lain->id]))
            ->assertOk()->assertViewHas('setoran', fn ($p) => $p->total() === 1);

        $this->get(route('admin.setoran.index', ['dari' => now()->subDay()->toDateString()]))
            ->assertOk()->assertViewHas('setoran', fn ($p) => ! $p->pluck('id')->contains($s1->id) && $p->pluck('id')->contains($s2->id));

        $this->get(route('admin.setoran.show', $s2))->assertOk()->assertSee('Kardus')->assertSee('6.000');
        $this->get(route('admin.setoran.create'))->assertOk();
        $this->get(route('admin.setoran.edit', $s2))->assertOk();
    }

    // U: koreksi berat/jenis -> total & saldo dihitung ulang
    public function test_p15_koreksi_setoran_menghitung_ulang_total_dan_saldo(): void
    {
        $setoran = $this->catatSetoran([['jenis_sampah_id' => $this->plastik->id, 'berat' => 2]]); // 6000
        $this->assertEquals(16000, (float) $this->nasabah->fresh()->saldo);

        // Harga plastik naik, koreksi tetap pakai harga saat transaksi; kardus pakai harga terbaru.
        $this->plastik->update(['harga_per_kg' => 5000]);

        $this->put(route('admin.setoran.update', $setoran), [
            'tanggal' => now()->toDateString(),
            'items' => [
                ['jenis_sampah_id' => $this->plastik->id, 'berat' => 1],   // 3000
                ['jenis_sampah_id' => $this->kertas->id, 'berat' => 5],    // 10000
            ],
        ])->assertRedirect(route('admin.setoran.show', $setoran));

        $setoran->refresh();
        $this->assertEquals(13000, (float) $setoran->total_rupiah);
        $this->assertEquals(6, (float) $setoran->total_berat);
        $this->assertEquals(23000, (float) $this->nasabah->fresh()->saldo); // 10000 + 13000

        // Koreksi turun
        $this->put(route('admin.setoran.update', $setoran), [
            'tanggal' => now()->toDateString(),
            'items' => [['jenis_sampah_id' => $this->kertas->id, 'berat' => 1]], // 2000
        ])->assertRedirect();

        $this->assertEquals(12000, (float) $this->nasabah->fresh()->saldo);
        $this->assertEquals(1, DetailSetoran::where('setoran_id', $setoran->id)->count());
    }

    public function test_p15_koreksi_ditolak_jika_saldo_tidak_cukup(): void
    {
        $setoran = $this->catatSetoran([['jenis_sampah_id' => $this->plastik->id, 'berat' => 10]]); // 30000
        $this->nasabah->update(['saldo' => 1000]); // sebagian besar sudah ditarik

        $this->put(route('admin.setoran.update', $setoran), [
            'tanggal' => now()->toDateString(),
            'items' => [['jenis_sampah_id' => $this->plastik->id, 'berat' => 1]],
        ])->assertSessionHasErrors('items');

        $this->assertEquals(30000, (float) $setoran->fresh()->total_rupiah);
        $this->assertEquals(1000, (float) $this->nasabah->fresh()->saldo);
    }

    // D: hapus -> saldo dikurangi balik
    public function test_p15_hapus_setoran_mengurangi_saldo(): void
    {
        $setoran = $this->catatSetoran([['jenis_sampah_id' => $this->kertas->id, 'berat' => 2]]); // 4000
        $this->assertEquals(14000, (float) $this->nasabah->fresh()->saldo);

        $this->delete(route('admin.setoran.destroy', $setoran))
            ->assertRedirect(route('admin.setoran.index'));

        $this->assertDatabaseMissing('setoran', ['id' => $setoran->id]);
        $this->assertDatabaseMissing('detail_setoran', ['setoran_id' => $setoran->id]);
        $this->assertEquals(10000, (float) $this->nasabah->fresh()->saldo);
    }

    public function test_p15_hapus_ditolak_jika_saldo_sudah_ditarik(): void
    {
        $setoran = $this->catatSetoran([['jenis_sampah_id' => $this->kertas->id, 'berat' => 10]]); // 20000
        $this->nasabah->update(['saldo' => 500]);

        $this->delete(route('admin.setoran.destroy', $setoran))->assertSessionHas('error');

        $this->assertDatabaseHas('setoran', ['id' => $setoran->id]);
        $this->assertEquals(500, (float) $this->nasabah->fresh()->saldo);
    }

    public function test_p15_nasabah_tidak_bisa_akses_setoran(): void
    {
        $this->actingAs($this->nasabah);
        $this->get(route('admin.setoran.index'))->assertForbidden();
    }
}
