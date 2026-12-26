<?php

namespace Tests\Feature;

use App\Models\JenisSampah;
use App\Models\MutasiStok;
use App\Models\Nasabah;
use App\Models\Pengepul;
use App\Models\PenjualanPengepul;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PenjualanPengepulTest extends TestCase
{
    use RefreshDatabase;

    private function createUser(string $role = 'Admin'): Nasabah
    {
        return Nasabah::create([
            'nama' => $role . ' Test',
            'email' => strtolower($role) . '.' . uniqid() . '@ecobank.test',
            'password' => Hash::make('password'),
            'role' => $role,
            'status' => 'Aktif',
        ]);
    }

    private function createPengepul(): Pengepul
    {
        return Pengepul::create([
            'nama' => 'CV Mitra Pengepul',
            'kontak' => '081234567890',
            'alamat' => 'Jl. Raya Bandung No. 1',
            'jenis_dibeli' => 'Plastik, Kertas',
        ]);
    }

    private function createJenisSampah(float $stok = 100.0): JenisSampah
    {
        $jenis = JenisSampah::create([
            'nama_jenis' => 'Plastik PET ' . uniqid(),
            'kategori' => 'Plastik',
            'satuan' => 'kg',
            'harga_per_kg' => 4000,
            'status_aktif' => true,
        ]);

        MutasiStok::create([
            'jenis_sampah_id' => $jenis->id,
            'tipe' => MutasiStok::TIPE_MASUK,
            'berat' => $stok,
            'perubahan' => $stok,
            'stok_sebelum' => 0,
            'stok_sesudah' => $stok,
            'alasan' => 'Stok awal test',
            'tanggal' => now()->toDateString(),
        ]);

        return $jenis;
    }

    public function test_admin_can_create_penjualan_and_stock_is_reduced(): void
    {
        $admin = $this->createUser('Admin');
        $pengepul = $this->createPengepul();
        $jenis = $this->createJenisSampah(50);

        $response = $this->actingAs($admin)->post(route('admin.penjualan.store'), [
            'pengepul_id' => $pengepul->id,
            'jenis_sampah_id' => $jenis->id,
            'tanggal_penjualan' => now()->toDateString(),
            'berat_kg' => 12.5,
            'harga_jual_per_kg' => 5000,
            'catatan' => 'Penjualan perdana',
        ]);

        $response->assertRedirect(route('admin.penjualan.index'));
        $this->assertDatabaseHas('penjualan_pengepul', [
            'pengepul_id' => $pengepul->id,
            'jenis_sampah_id' => $jenis->id,
            'berat_kg' => 12.50,
            'total_pendapatan' => 62500.00,
        ]);
        $this->assertEquals(37.50, MutasiStok::stokSaatIni($jenis->id));
    }

    public function test_create_penjualan_rejected_when_stock_is_insufficient(): void
    {
        $admin = $this->createUser('Admin');
        $pengepul = $this->createPengepul();
        $jenis = $this->createJenisSampah(5);

        $response = $this->actingAs($admin)->post(route('admin.penjualan.store'), [
            'pengepul_id' => $pengepul->id,
            'jenis_sampah_id' => $jenis->id,
            'tanggal_penjualan' => now()->toDateString(),
            'berat_kg' => 10,
            'harga_jual_per_kg' => 5000,
        ]);

        $response->assertSessionHasErrors('berat_kg');
        $this->assertDatabaseCount('penjualan_pengepul', 0);
        $this->assertEquals(5.00, MutasiStok::stokSaatIni($jenis->id));
    }

    public function test_update_and_delete_penjualan_recalculates_and_restores_stock(): void
    {
        $admin = $this->createUser('Admin');
        $pengepul = $this->createPengepul();
        $jenis = $this->createJenisSampah(40);

        $this->actingAs($admin)->post(route('admin.penjualan.store'), [
            'pengepul_id' => $pengepul->id,
            'jenis_sampah_id' => $jenis->id,
            'tanggal_penjualan' => now()->toDateString(),
            'berat_kg' => 10,
            'harga_jual_per_kg' => 4000,
        ]);

        $penjualan = PenjualanPengepul::firstOrFail();
        $this->assertEquals(30.00, MutasiStok::stokSaatIni($jenis->id));

        // Update berat dari 10 -> 15 kg
        $this->actingAs($admin)->put(route('admin.penjualan.update', $penjualan), [
            'pengepul_id' => $pengepul->id,
            'jenis_sampah_id' => $jenis->id,
            'tanggal_penjualan' => now()->toDateString(),
            'berat_kg' => 15,
            'harga_jual_per_kg' => 4500,
        ])->assertRedirect(route('admin.penjualan.show', $penjualan));

        $this->assertEquals(25.00, MutasiStok::stokSaatIni($jenis->id));
        $this->assertEquals(67500.00, (float) $penjualan->fresh()->total_pendapatan);

        // Read index, show, export CSV, cetak
        $this->actingAs($admin)->get(route('admin.penjualan.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.penjualan.show', $penjualan))->assertOk();
        $this->actingAs($admin)->get(route('admin.penjualan.export-csv'))
            ->assertOk()
            ->assertHeader('content-type', 'text/csv; charset=UTF-8');
        $this->actingAs($admin)->get(route('admin.penjualan.cetak'))->assertOk();

        // Delete -> stok kembali ke 40
        $this->actingAs($admin)->delete(route('admin.penjualan.destroy', $penjualan))
            ->assertRedirect(route('admin.penjualan.index'));

        $this->assertDatabaseCount('penjualan_pengepul', 0);
        $this->assertEquals(40.00, MutasiStok::stokSaatIni($jenis->id));
    }

    public function test_nasabah_cannot_access_admin_penjualan(): void
    {
        $nasabah = $this->createUser('Nasabah');

        $this->actingAs($nasabah)
            ->get(route('admin.penjualan.index'))
            ->assertForbidden();
    }
}
