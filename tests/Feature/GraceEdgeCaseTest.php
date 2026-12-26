<?php

namespace Tests\Feature;

use App\Models\MetodePenarikan;
use App\Models\Nasabah;
use App\Models\PenarikanSaldo;
use App\Models\PenarikanSaldoLog;
use App\Models\Reward;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GraceEdgeCaseTest extends TestCase
{
    use RefreshDatabase;

    private Nasabah $admin;
    private Nasabah $petugas;
    private Nasabah $nasabah;
    private MetodePenarikan $metode;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = Nasabah::create([
            'nama'     => 'Admin Penguji',
            'email'    => 'admin.edge@ecobank.test',
            'password' => bcrypt('password'),
            'role'     => 'Admin',
            'status'   => 'Aktif',
        ]);

        $this->petugas = Nasabah::create([
            'nama'     => 'Petugas Penguji',
            'email'    => 'petugas.edge@ecobank.test',
            'password' => bcrypt('password'),
            'role'     => 'Petugas',
            'status'   => 'Aktif',
        ]);

        $this->nasabah = Nasabah::create([
            'nama'     => 'Warga Penguji',
            'email'    => 'warga.edge@ecobank.test',
            'password' => bcrypt('password'),
            'role'     => 'Nasabah',
            'status'   => 'Aktif',
            'nik'      => '3201010101019999',
            'saldo'    => 500000,
        ]);

        $this->metode = MetodePenarikan::create([
            'nama_metode'   => 'Transfer Bank Mandiri',
            'kategori'      => 'transfer',
            'minimal_tarik' => 25000,
            'status_aktif'  => true,
        ]);
    }

    public function test_tamu_belum_login_diarahkan_ke_halaman_login(): void
    {
        $this->get(route('admin.rewards.index'))->assertRedirect(route('login'));
        $this->get(route('admin.metode-penarikan.index'))->assertRedirect(route('login'));
        $this->get(route('admin.penarikan-saldo.index'))->assertRedirect(route('login'));
        $this->get(route('admin.penarikan-saldo.analitik'))->assertRedirect(route('login'));
        $this->get(route('admin.penarikan-saldo.cetak'))->assertRedirect(route('login'));
        $this->get(route('penarikan-saldo.public'))->assertRedirect(route('login'));
    }

    public function test_audit_log_tercatat_dan_double_selesai_tidak_potong_saldo_ganda(): void
    {
        $this->actingAs($this->admin);

        $this->post(route('admin.penarikan-saldo.store'), [
            'nasabah_id'          => $this->nasabah->id,
            'metode_penarikan_id' => $this->metode->id,
            'jumlah'              => 100000,
            'catatan'             => 'Pengajuan awal',
        ])->assertRedirect(route('admin.penarikan-saldo.index'));

        $penarikan = PenarikanSaldo::firstOrFail();
        $this->assertDatabaseHas('penarikan_saldo_logs', [
            'penarikan_saldo_id' => $penarikan->id,
            'status_lama'        => null,
            'status_baru'        => 'diajukan',
        ]);

        $this->patch(route('admin.penarikan-saldo.setujui', $penarikan))->assertRedirect();
        $this->assertDatabaseHas('penarikan_saldo_logs', [
            'penarikan_saldo_id' => $penarikan->id,
            'status_lama'        => 'diajukan',
            'status_baru'        => 'disetujui',
        ]);

        $this->patch(route('admin.penarikan-saldo.selesaikan', $penarikan))->assertRedirect();
        $this->assertEquals(400000, (float) $this->nasabah->fresh()->saldo);

        $this->put(route('admin.penarikan-saldo.update', $penarikan), [
            'status'  => 'selesai',
            'catatan' => 'Konfirmasi ulang',
        ])->assertRedirect();

        $this->assertEquals(400000, (float) $this->nasabah->fresh()->saldo);
        $this->assertGreaterThanOrEqual(3, PenarikanSaldoLog::where('penarikan_saldo_id', $penarikan->id)->count());
    }

    public function test_bulk_approve_dan_reject_hanya_memproses_status_diajukan(): void
    {
        $this->actingAs($this->admin);

        $p1 = PenarikanSaldo::create([
            'nasabah_id'          => $this->nasabah->id,
            'metode_penarikan_id' => $this->metode->id,
            'jumlah'              => 50000,
            'status'              => 'diajukan',
        ]);
        $p2 = PenarikanSaldo::create([
            'nasabah_id'          => $this->nasabah->id,
            'metode_penarikan_id' => $this->metode->id,
            'jumlah'              => 60000,
            'status'              => 'diajukan',
        ]);
        $selesai = PenarikanSaldo::create([
            'nasabah_id'          => $this->nasabah->id,
            'metode_penarikan_id' => $this->metode->id,
            'jumlah'              => 70000,
            'status'              => 'selesai',
        ]);

        $this->post(route('admin.penarikan-saldo.bulk'), [
            'ids'     => [$p1->id, $p2->id, $selesai->id],
            'aksi'    => 'disetujui',
            'catatan' => 'Disetujui serentak',
        ])->assertRedirect();

        $this->assertSame('disetujui', $p1->fresh()->status);
        $this->assertSame('disetujui', $p2->fresh()->status);
        $this->assertSame('selesai', $selesai->fresh()->status);

        $p3 = PenarikanSaldo::create([
            'nasabah_id'          => $this->nasabah->id,
            'metode_penarikan_id' => $this->metode->id,
            'jumlah'              => 30000,
            'status'              => 'diajukan',
        ]);

        $this->post(route('admin.penarikan-saldo.bulk'), [
            'ids'     => [$p3->id],
            'aksi'    => 'ditolak',
            'catatan' => 'Ditolak massal',
        ])->assertRedirect();

        $this->assertSame('ditolak', $p3->fresh()->status);
        $this->assertEquals(500000, (float) $this->nasabah->fresh()->saldo);
    }

    public function test_export_csv_reward_metode_dan_penarikan_saldo(): void
    {
        $this->actingAs($this->admin);

        Reward::create([
            'nama_reward'  => 'Tumbler Stainless',
            'poin_harga'   => 200,
            'stok'         => 10,
            'status_aktif' => true,
        ]);

        PenarikanSaldo::create([
            'nasabah_id'          => $this->nasabah->id,
            'metode_penarikan_id' => $this->metode->id,
            'jumlah'              => 85000,
            'status'              => 'selesai',
        ]);

        $resReward = $this->get(route('admin.rewards.export-csv'));
        $resReward->assertOk();
        $this->assertStringContainsString('text/csv', (string) $resReward->headers->get('content-type'));
        $this->assertStringContainsString('Tumbler Stainless', $resReward->streamedContent());

        $resMetode = $this->get(route('admin.metode-penarikan.export-csv'));
        $resMetode->assertOk();
        $this->assertStringContainsString('Transfer Bank Mandiri', $resMetode->streamedContent());

        $resPenarikan = $this->get(route('admin.penarikan-saldo.export-csv'));
        $resPenarikan->assertOk();
        $this->assertStringContainsString('Warga Penguji', $resPenarikan->streamedContent());
    }

    public function test_halaman_analitik_cetak_laporan_riwayat_nasabah_dan_struk(): void
    {
        $item = PenarikanSaldo::create([
            'nasabah_id'          => $this->nasabah->id,
            'metode_penarikan_id' => $this->metode->id,
            'jumlah'              => 90000,
            'status'              => 'selesai',
        ]);

        $this->actingAs($this->petugas);
        $this->get(route('admin.penarikan-saldo.analitik', ['hari' => 14]))
            ->assertOk()
            ->assertSee('Analitik Penarikan Saldo');

        $this->get(route('admin.penarikan-saldo.cetak', ['status' => 'selesai']))
            ->assertOk()
            ->assertSee('Laporan Rekap Penarikan Saldo')
            ->assertSee('Warga Penguji')
            ->assertSee('90.000');

        $this->get(route('admin.penarikan-saldo.nasabah', $this->nasabah))
            ->assertOk()
            ->assertSee('Warga Penguji');

        $this->get(route('admin.penarikan-saldo.struk', $item))
            ->assertOk()
            ->assertSee('90.000');

        $this->actingAs($this->nasabah);
        $this->get(route('penarikan-saldo.public.struk', $item))
            ->assertOk()
            ->assertSee('90.000');

        $this->get(route('admin.penarikan-saldo.analitik'))->assertStatus(403);
        $this->get(route('admin.penarikan-saldo.cetak'))->assertStatus(403);
    }

    public function test_boundary_nominal_pas_minimal_dan_pas_saldo_serta_filter_nasabah(): void
    {
        $this->actingAs($this->nasabah);

        $this->post(route('penarikan-saldo.public.store'), [
            'metode_penarikan_id' => $this->metode->id,
            'jumlah'              => 25000,
            'catatan'             => 'Tarik pas batas minimal',
        ])->assertRedirect(route('penarikan-saldo.public'));

        $this->post(route('penarikan-saldo.public.store'), [
            'metode_penarikan_id' => $this->metode->id,
            'jumlah'              => 475000,
            'catatan'             => 'Tarik pas seluruh sisa saldo',
        ])->assertRedirect(route('penarikan-saldo.public'));

        $today = now()->format('Y-m-d');
        $this->get(route('penarikan-saldo.public', [
            'status'         => 'diajukan',
            'dari_tanggal'   => $today,
            'sampai_tanggal' => $today,
        ]))
            ->assertOk()
            ->assertSee('25.000')
            ->assertSee('475.000');
    }
}