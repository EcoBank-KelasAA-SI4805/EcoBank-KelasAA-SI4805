<?php

namespace Tests\Unit;

use App\Models\MetodePenarikan;
use App\Models\Nasabah;
use App\Models\PenarikanSaldo;
use App\Models\PenarikanSaldoLog;
use App\Services\PenarikanSaldoService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PenarikanSaldoServiceTest extends TestCase
{
    use RefreshDatabase;

    private PenarikanSaldoService $service;
    private Nasabah $admin;
    private Nasabah $nasabah;
    private MetodePenarikan $tunai;
    private MetodePenarikan $transfer;
    private MetodePenarikan $nonaktif;

    protected function setUp(): void
    {
        parent::setUp();

        $this->service = new PenarikanSaldoService();

        $this->admin = Nasabah::create([
            'nama'   => 'Admin Service',
            'email'  => 'admin.svc@ecobank.test',
            'role'   => 'Admin',
            'status' => 'Aktif',
        ]);

        $this->nasabah = Nasabah::create([
            'nama'   => 'Nasabah Service',
            'email'  => 'warga.svc@ecobank.test',
            'role'   => 'Nasabah',
            'status' => 'Aktif',
            'saldo'  => 400000,
        ]);

        $this->tunai = MetodePenarikan::create([
            'nama_metode'   => 'Kasir Tunai Svc',
            'kategori'      => 'tunai',
            'minimal_tarik' => 10000,
            'status_aktif'  => true,
        ]);

        $this->transfer = MetodePenarikan::create([
            'nama_metode'   => 'Transfer BRI Svc',
            'kategori'      => 'transfer',
            'minimal_tarik' => 50000,
            'status_aktif'  => true,
        ]);

        $this->nonaktif = MetodePenarikan::create([
            'nama_metode'   => 'Metode Mati Svc',
            'kategori'      => 'ewallet',
            'minimal_tarik' => 10000,
            'status_aktif'  => false,
        ]);
    }

    public function test_ajukan_berhasil_dan_gagal_validasi_aturan_bisnis(): void
    {
        $gagalMetode = $this->service->ajukan($this->nasabah, [
            'metode_penarikan_id' => $this->nonaktif->id,
            'jumlah'              => 50000,
        ], $this->nasabah->id);
        $this->assertNotNull($gagalMetode['error']);
        $this->assertNull($gagalMetode['penarikan']);

        $gagalMinimal = $this->service->ajukan($this->nasabah, [
            'metode_penarikan_id' => $this->transfer->id,
            'jumlah'              => 20000,
        ], $this->nasabah->id);
        $this->assertStringContainsString('kurang dari minimal', $gagalMinimal['error']);

        $gagalSaldo = $this->service->ajukan($this->nasabah, [
            'metode_penarikan_id' => $this->tunai->id,
            'jumlah'              => 900000,
        ], $this->nasabah->id);
        $this->assertStringContainsString('tidak mencukupi', $gagalSaldo['error']);

        $sukses = $this->service->ajukan($this->nasabah, [
            'metode_penarikan_id' => $this->tunai->id,
            'jumlah'              => 100000,
            'catatan'             => '  Tarik tunai rutin  ',
        ], $this->nasabah->id);

        $this->assertNull($sukses['error']);
        $this->assertNotNull($sukses['penarikan']);
        $this->assertSame('diajukan', $sukses['penarikan']->status);
        $this->assertSame('Tarik tunai rutin', $sukses['penarikan']->catatan);
        $this->assertCount(1, $sukses['penarikan']->logs);
    }

    public function test_ubah_status_selesai_kurangi_saldo_dan_tolak_jika_saldo_kurang(): void
    {
        $item = PenarikanSaldo::create([
            'nasabah_id'          => $this->nasabah->id,
            'metode_penarikan_id' => $this->tunai->id,
            'jumlah'              => 300000,
            'status'              => 'diajukan',
        ]);

        $this->assertTrue($this->service->ubahStatus($item, 'disetujui', 'ACC tahap 1', $this->admin->id));
        $this->assertEquals(400000, (float) $this->nasabah->fresh()->saldo);

        $this->assertTrue($this->service->ubahStatus($item->fresh(), 'selesai', 'Dana diserahkan', $this->admin->id));
        $this->assertEquals(100000, (float) $this->nasabah->fresh()->saldo);

        $kedua = PenarikanSaldo::create([
            'nasabah_id'          => $this->nasabah->id,
            'metode_penarikan_id' => $this->tunai->id,
            'jumlah'              => 200000,
            'status'              => 'diajukan',
        ]);

        $this->assertFalse($this->service->ubahStatus($kedua, 'selesai', 'Coba paksa', $this->admin->id));
        $this->assertEquals(100000, (float) $this->nasabah->fresh()->saldo);
        $this->assertSame('diajukan', $kedua->fresh()->status);
    }

    public function test_perbarui_pengajuan_edit_detail_log_dan_lock_status_final(): void
    {
        $item = PenarikanSaldo::create([
            'nasabah_id'          => $this->nasabah->id,
            'metode_penarikan_id' => $this->tunai->id,
            'jumlah'              => 50000,
            'status'              => 'disetujui',
        ]);

        $res = $this->service->perbaruiPengajuan($item, [
            'metode_penarikan_id' => $this->transfer->id,
            'jumlah'              => 120000,
            'status'              => 'disetujui',
            'catatan'             => 'Pindah ke transfer',
        ], $this->admin->id);

        $this->assertNull($res['error']);
        $this->assertEquals(120000, (float) $item->fresh()->jumlah);
        $this->assertSame($this->transfer->id, $item->fresh()->metode_penarikan_id);
        $this->assertGreaterThanOrEqual(1, PenarikanSaldoLog::where('penarikan_saldo_id', $item->id)->count());

        $done = $this->service->perbaruiPengajuan($item->fresh(), [
            'metode_penarikan_id' => $this->transfer->id,
            'jumlah'              => 120000,
            'status'              => 'selesai',
            'catatan'             => 'Selesai transfer',
        ], $this->admin->id);

        $this->assertNull($done['error']);
        $this->assertEquals(280000, (float) $this->nasabah->fresh()->saldo);

        $locked = $this->service->perbaruiPengajuan($item->fresh(), [
            'metode_penarikan_id' => $this->tunai->id,
            'jumlah'              => 20000,
            'status'              => 'selesai',
        ], $this->admin->id);

        $this->assertNotNull($locked['error']);
        $this->assertSame('jumlah', $locked['field']);
    }

    public function test_proses_bulk_batalkan_dan_ringkasan_analitik(): void
    {
        $a1 = PenarikanSaldo::create([
            'nasabah_id'          => $this->nasabah->id,
            'metode_penarikan_id' => $this->tunai->id,
            'jumlah'              => 30000,
            'status'              => 'diajukan',
        ]);
        $a2 = PenarikanSaldo::create([
            'nasabah_id'          => $this->nasabah->id,
            'metode_penarikan_id' => $this->transfer->id,
            'jumlah'              => 80000,
            'status'              => 'selesai',
        ]);
        $a3 = PenarikanSaldo::create([
            'nasabah_id'          => $this->nasabah->id,
            'metode_penarikan_id' => $this->tunai->id,
            'jumlah'              => 40000,
            'status'              => 'ditolak',
        ]);

        $this->assertFalse($this->service->batalkan($a2));
        $this->assertSame(1, $this->service->prosesBulk([$a1->id, $a2->id, $a3->id], 'disetujui', 'Batch 1', $this->admin->id));
        $this->assertSame('disetujui', $a1->fresh()->status);

        $analitik7 = $this->service->ringkasanAnalitik(7);
        $analitik99 = $this->service->ringkasanAnalitik(99);

        $this->assertSame(7, $analitik7['hari']);
        $this->assertSame(7, $analitik99['hari']);
        $this->assertSame(3, $analitik7['totalPengajuan']);
        $this->assertSame(1, $analitik7['totalSelesai']);
        $this->assertEquals(80000.0, $analitik7['rataRataNominal']);
        $this->assertCount(7, $analitik7['trenLabels']);
        $this->assertCount(3, $analitik7['komposisiLabels']);
    }
}