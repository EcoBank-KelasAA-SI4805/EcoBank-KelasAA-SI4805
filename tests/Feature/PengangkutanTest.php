<?php

namespace Tests\Feature;

use App\Models\Angkut;
use App\Models\KendaraanPengangkut;
use App\Models\Nasabah;
use App\Models\Pengepul;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PengangkutanTest extends TestCase
{
    use RefreshDatabase;

    private Pengepul $pengepul;
    private KendaraanPengangkut $kendaraan;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(Nasabah::create([
            'nama' => 'Admin Test',
            'email' => 'admin@test.id',
            'password' => 'password',
            'role' => 'Admin',
            'status' => 'Aktif',
        ]));

        $this->pengepul = Pengepul::create([
            'nama' => 'CV Maju', 'kontak' => '0800', 'alamat' => 'Bandung', 'jenis_dibeli' => 'Plastik',
        ]);
        $this->kendaraan = KendaraanPengangkut::create([
            'nama' => 'Pickup 1', 'nomor_polisi' => 'D 1 AB', 'jenis' => 'Pickup', 'status' => 'tersedia',
        ]);
    }

    private function data(array $ubah = []): array
    {
        return array_merge([
            'id_pengepul' => $this->pengepul->id,
            'id_kendaraan' => $this->kendaraan->id,
            'sopir' => 'Budi',
            'muatan_kg' => 100,
            'tanggal' => '2026-12-15',
            'status' => 'dijadwalkan',
        ], $ubah);
    }

    public function test_simpan_dan_tampilkan_nama_relasi(): void
    {
        $this->get(route('admin.pengangkutan.create'))->assertOk()->assertSee('CV Maju')->assertSee('D 1 AB');
        $this->post(route('admin.pengangkutan.store'), $this->data())->assertSessionHasNoErrors();

        $angkut = Angkut::firstOrFail();
        $this->get(route('admin.pengangkutan.index'))->assertOk()->assertSee('CV Maju');
        $this->get(route('admin.pengangkutan.show', $angkut))->assertOk()->assertSee('D 1 AB');
        $this->get(route('admin.pengangkutan.edit', $angkut))->assertOk();
    }

    public function test_id_tidak_terdaftar_dan_kendaraan_servis_ditolak(): void
    {
        $this->post(route('admin.pengangkutan.store'), $this->data(['id_pengepul' => 999]))
            ->assertSessionHasErrors('id_pengepul');

        $this->kendaraan->update(['status' => 'servis']);
        $this->post(route('admin.pengangkutan.store'), $this->data())
            ->assertSessionHasErrors('id_kendaraan');
    }

    public function test_master_yang_dipakai_tidak_bisa_dihapus(): void
    {
        Angkut::create($this->data());

        $this->delete(route('admin.pengepul.destroy', $this->pengepul))->assertSessionHas('error');
        $this->delete(route('admin.kendaraan.destroy', $this->kendaraan))->assertSessionHas('error');
        $this->assertModelExists($this->pengepul);
        $this->assertModelExists($this->kendaraan);
    }
}
