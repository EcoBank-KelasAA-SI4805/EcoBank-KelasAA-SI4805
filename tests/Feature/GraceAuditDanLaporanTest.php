<?php

namespace Tests\Feature;

use App\Models\MetodePenarikan;
use App\Models\Nasabah;
use App\Models\PenarikanSaldo;
use App\Models\PenarikanSaldoLog;
use App\Models\Reward;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GraceAuditDanLaporanTest extends TestCase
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
            'nama'     => 'Admin Audit',
            'email'    => 'admin.audit@ecobank.test',
            'password' => bcrypt('password'),
            'role'     => 'Admin',
            'status'   => 'Aktif',
        ]);

        $this->petugas = Nasabah::create([
            'nama'     => 'Petugas Audit',
            'email'    => 'petugas.audit@ecobank.test',
            'password' => bcrypt('password'),
            'role'     => 'Petugas',
            'status'   => 'Aktif',
        ]);

        $this->nasabah = Nasabah::create([
            'nama'     => 'Warga Audit',
            'email'    => 'warga.audit@ecobank.test',
            'password' => bcrypt('password'),
            'role'     => 'Nasabah',
            'status'   => 'Aktif',
            'nik'      => '3201010101018888',
            'rw'       => '04',
            'saldo'    => 600000,
        ]);

        $this->metode = MetodePenarikan::create([
            'nama_metode'   => 'Bank Syariah Indonesia',
            'kategori'      => 'transfer',
            'minimal_tarik' => 25000,
            'status_aktif'  => true,
        ]);
    }

    public function test_admin_dan_petugas_bisa_lihat_audit_log_dan_export_csv_log(): void
    {
        $penarikan = PenarikanSaldo::create([
            'nasabah_id'          => $this->nasabah->id,
            'metode_penarikan_id' => $this->metode->id,
            'jumlah'              => 150000,
            'status'              => 'selesai',
            'catatan'             => 'Pencairan selesai audit',
        ]);

        PenarikanSaldoLog::create([
            'penarikan_saldo_id' => $penarikan->id,
            'diubah_oleh_id'     => $this->petugas->id,
            'status_lama'        => 'disetujui',
            'status_baru'        => 'selesai',
            'catatan'            => 'Audit selesai terverifikasi',
        ]);

        $this->actingAs($this->admin);
        $this->get(route('admin.penarikan-saldo.logs'))
            ->assertOk()
            ->assertSee('Audit Log Penarikan Saldo')
            ->assertSee('Warga Audit')
            ->assertSee('Audit selesai terverifikasi');

        $this->get(route('admin.penarikan-saldo.logs', [
            'status' => 'selesai',
            'q'      => 'Warga Audit',
        ]))
            ->assertOk()
            ->assertSee('Audit selesai terverifikasi');

        $csvRes = $this->get(route('admin.penarikan-saldo.logs.export-csv', ['status' => 'selesai']));
        $csvRes->assertOk();
        $this->assertStringContainsString('text/csv', (string) $csvRes->headers->get('content-type'));
        $this->assertStringContainsString('Audit selesai terverifikasi', $csvRes->streamedContent());

        $this->actingAs($this->nasabah);
        $this->get(route('admin.penarikan-saldo.logs'))->assertStatus(403);
        $this->get(route('admin.penarikan-saldo.logs.export-csv'))->assertStatus(403);
    }

    public function test_halaman_cetak_katalog_reward_rekap_metode_dan_riwayat_nasabah(): void
    {
        Reward::create([
            'nama_reward'  => 'Botol Kaca Eco',
            'poin_harga'   => 180,
            'stok'         => 15,
            'status_aktif' => true,
        ]);

        PenarikanSaldo::create([
            'nasabah_id'          => $this->nasabah->id,
            'metode_penarikan_id' => $this->metode->id,
            'jumlah'              => 110000,
            'status'              => 'selesai',
            'catatan'             => 'Riwayat cetak warga',
        ]);

        $this->actingAs($this->admin);
        $this->get(route('admin.rewards.cetak'))
            ->assertOk()
            ->assertSee('Laporan Katalog')
            ->assertSee('Botol Kaca Eco');

        $this->get(route('admin.metode-penarikan.cetak'))
            ->assertOk()
            ->assertSee('Laporan Rekap Pencairan per Metode Penarikan')
            ->assertSee('Bank Syariah Indonesia');

        $this->actingAs($this->nasabah);
        $this->get(route('penarikan-saldo.public.cetak-riwayat', ['status' => 'selesai']))
            ->assertOk()
            ->assertSee('Rekap Riwayat Penarikan Saldo Nasabah')
            ->assertSee('Warga Audit')
            ->assertSee('110.000');

        $this->get(route('admin.rewards.cetak'))->assertStatus(403);
        $this->get(route('admin.metode-penarikan.cetak'))->assertStatus(403);
    }

    public function test_filter_log_pencarian_kosong_mengembalikan_tabel_kosong(): void
    {
        $this->actingAs($this->petugas);

        $this->get(route('admin.penarikan-saldo.logs', [
            'q' => 'NamaTidakAdaSamaSekali999',
        ]))
            ->assertOk()
            ->assertSee('Belum ada aktivitas log penarikan saldo yang tercatat.');
    }
}