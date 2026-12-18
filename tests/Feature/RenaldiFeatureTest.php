<?php

namespace Tests\Feature;

use App\Models\Nasabah;
use App\Models\Pengeluaran;
use App\Models\Pengumuman;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class RenaldiFeatureTest extends TestCase
{
    use RefreshDatabase;

    private function createAdmin(): Nasabah
    {
        return Nasabah::create([
            'nama' => 'Renaldi Admin',
            'email' => 'renaldi.test@ecobank.test',
            'password' => Hash::make('password'),
            'role' => 'Admin',
            'status' => 'Aktif',
        ]);
    }

    public function test_admin_can_crud_pengeluaran_and_export_csv_and_cetak(): void
    {
        $admin = $this->createAdmin();

        $response = $this->actingAs($admin)->post(route('admin.pengeluaran.store'), [
            'tanggal' => now()->toDateString(),
            'kategori' => 'BBM & Transportasi',
            'nominal' => 150000,
            'keterangan' => 'Isi bensin operasional',
        ]);

        $response->assertRedirect(route('admin.pengeluaran.index'));
        $this->assertDatabaseHas('pengeluaran', [
            'kategori' => 'BBM & Transportasi',
            'nominal' => 150000,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.pengeluaran.index', ['kategori' => 'BBM & Transportasi']))
            ->assertOk()
            ->assertSee('Isi bensin operasional');

        $this->actingAs($admin)
            ->get(route('admin.pengeluaran.export-csv'))
            ->assertOk()
            ->assertHeader('content-type', 'text/csv; charset=UTF-8');

        $this->actingAs($admin)
            ->get(route('admin.pengeluaran.cetak'))
            ->assertOk()
            ->assertSee('Laporan Pengeluaran Operasional');
    }

    public function test_admin_can_crud_and_pin_pengumuman_and_public_cannot_view_scheduled(): void
    {
        $admin = $this->createAdmin();

        $this->actingAs($admin)->post(route('admin.pengumuman.store'), [
            'judul' => 'Pengumuman Penting Hari Ini',
            'kategori' => 'Penting',
            'tanggal_tayang' => now()->toDateString(),
            'isi' => 'Isi pengumuman penting untuk seluruh nasabah.',
            'is_pinned' => '1',
        ])->assertRedirect(route('admin.pengumuman.index'));

        $tayang = Pengumuman::where('judul', 'Pengumuman Penting Hari Ini')->firstOrFail();
        $this->assertTrue($tayang->is_pinned);
        $this->assertSame('Penting', $tayang->kategori);

        // Toggle pin
        $this->actingAs($admin)
            ->patch(route('admin.pengumuman.pin', $tayang))
            ->assertRedirect();
        $this->assertFalse($tayang->fresh()->is_pinned);

        // Pengumuman terjadwal (besok) tidak boleh bisa diakses publik
        $terjadwal = Pengumuman::create([
            'judul' => 'Pengumuman Masa Depan',
            'kategori' => 'Jadwal',
            'tanggal_tayang' => now()->addDays(3)->toDateString(),
            'isi' => 'Belum boleh tayang.',
            'is_pinned' => false,
        ]);

        $this->get(route('pengumuman.public.show', $tayang))->assertOk();
        $this->get(route('pengumuman.public.show', $terjadwal))->assertNotFound();
    }
}
