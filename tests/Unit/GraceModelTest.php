<?php

namespace Tests\Unit;

use App\Models\MetodePenarikan;
use App\Models\Nasabah;
use App\Models\PenarikanSaldo;
use App\Models\PenarikanSaldoLog;
use App\Models\Reward;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GraceModelTest extends TestCase
{
    use RefreshDatabase;

    public function test_metode_penarikan_helper_kategori_csv_dan_relasi(): void
    {
        $transfer = MetodePenarikan::create([
            'nama_metode'   => 'Bank BCA',
            'kategori'      => 'transfer',
            'minimal_tarik' => 25000,
            'status_aktif'  => true,
        ]);

        $ewallet = MetodePenarikan::create([
            'nama_metode'   => 'GoPay',
            'kategori'      => 'ewallet',
            'minimal_tarik' => 15000,
            'status_aktif'  => true,
        ]);

        $tunai = MetodePenarikan::create([
            'nama_metode'   => 'Kasir Loket',
            'kategori'      => 'tunai',
            'minimal_tarik' => 10000,
            'status_aktif'  => false,
        ]);

        $this->assertSame('Transfer Bank', $transfer->kategoriLabel());
        $this->assertSame('cat-transfer', $transfer->kategoriClass());
        $this->assertSame([1, 'Bank BCA', 'Transfer Bank', 25000, 'Aktif', '-'], $transfer->toCsvRow(1));

        $this->assertSame('E-Wallet', $ewallet->kategoriLabel());
        $this->assertSame('cat-ewallet', $ewallet->kategoriClass());

        $this->assertSame('Kasir Tunai', $tunai->kategoriLabel());
        $this->assertSame('cat-tunai', $tunai->kategoriClass());
        $this->assertFalse($tunai->status_aktif);
    }

    public function test_penarikan_saldo_helper_status_edit_batal_dan_relasi(): void
    {
        $nasabah = Nasabah::create([
            'nama'   => 'Andi Unit',
            'email'  => 'andi.unit@ecobank.test',
            'role'   => 'Nasabah',
            'status' => 'Aktif',
            'saldo'  => 200000,
        ]);

        $metode = MetodePenarikan::create([
            'nama_metode'   => 'Kasir Tunai',
            'kategori'      => 'tunai',
            'minimal_tarik' => 10000,
            'status_aktif'  => true,
        ]);

        $cases = [
            'diajukan'  => ['Diajukan', 'pending', true, true],
            'disetujui' => ['Disetujui', 'info', false, true],
            'ditolak'   => ['Ditolak', 'danger', false, false],
            'selesai'   => ['Selesai', 'success', false, false],
        ];

        foreach ($cases as $status => [$label, $class, $canCancel, $canEdit]) {
            $item = PenarikanSaldo::create([
                'nasabah_id'          => $nasabah->id,
                'metode_penarikan_id' => $metode->id,
                'jumlah'              => 50000,
                'status'              => $status,
            ]);

            $this->assertSame($label, $item->statusLabel());
            $this->assertSame($class, $item->statusClass());
            $this->assertSame($canCancel, $item->bisaDibatalkan());
            $this->assertSame($canEdit, $item->bisaDiedit());
        }

        $this->assertCount(4, $nasabah->penarikanSaldo);
        $this->assertCount(4, $metode->penarikanSaldo);
    }

    public function test_reward_model_casting_helper_dan_csv(): void
    {
        $reward = Reward::create([
            'nama_reward'  => 'Tumbler Bambu',
            'poin_harga'   => '250',
            'stok'         => '12',
            'deskripsi'    => 'Ramah lingkungan',
            'status_aktif' => 1,
        ]);

        $this->assertIsInt($reward->poin_harga);
        $this->assertIsInt($reward->stok);
        $this->assertIsBool($reward->status_aktif);
        $this->assertSame(250, $reward->poin_harga);
        $this->assertSame(12, $reward->stok);
        $this->assertTrue($reward->status_aktif);
        $this->assertTrue($reward->tersedia());
        $this->assertSame('Aktif', $reward->statusLabel());
        $this->assertSame([1, 'Tumbler Bambu', 250, 12, 'Aktif', 'Ramah lingkungan'], $reward->toCsvRow(1));
    }

    public function test_penarikan_saldo_log_label_dan_relasi(): void
    {
        $nasabah = Nasabah::create([
            'nama'   => 'Log Nasabah',
            'email'  => 'log.unit@ecobank.test',
            'role'   => 'Nasabah',
            'status' => 'Aktif',
            'saldo'  => 150000,
        ]);

        $metode = MetodePenarikan::create([
            'nama_metode'   => 'Dana Unit',
            'kategori'      => 'ewallet',
            'minimal_tarik' => 10000,
            'status_aktif'  => true,
        ]);

        $penarikan = PenarikanSaldo::create([
            'nasabah_id'          => $nasabah->id,
            'metode_penarikan_id' => $metode->id,
            'jumlah'              => 45000,
            'status'              => 'disetujui',
        ]);

        $log = PenarikanSaldoLog::create([
            'penarikan_saldo_id' => $penarikan->id,
            'diubah_oleh_id'     => $nasabah->id,
            'status_lama'        => 'diajukan',
            'status_baru'        => 'disetujui',
            'catatan'            => 'Terverifikasi',
        ]);

        $this->assertSame('Baru Dibuat', $log->labelStatus(null));
        $this->assertSame('Diajukan', $log->labelStatus('diajukan'));
        $this->assertSame('Disetujui', $log->labelStatus('disetujui'));
        $this->assertSame($penarikan->id, $log->penarikanSaldo->id);
        $this->assertSame($nasabah->id, $log->diubahOleh->id);
        $this->assertCount(1, $penarikan->logs);
    }

    public function test_penarikan_saldo_scope_filter_dan_csv_row(): void
    {
        $nasabah = Nasabah::create([
            'nama'   => 'Siti Scope',
            'email'  => 'siti.scope@ecobank.test',
            'nik'    => '3201010101017777',
            'role'   => 'Nasabah',
            'status' => 'Aktif',
            'saldo'  => 300000,
        ]);

        $metode = MetodePenarikan::create([
            'nama_metode'   => 'Transfer BNI',
            'kategori'      => 'transfer',
            'minimal_tarik' => 20000,
            'status_aktif'  => true,
        ]);

        $item = PenarikanSaldo::create([
            'nasabah_id'          => $nasabah->id,
            'metode_penarikan_id' => $metode->id,
            'jumlah'              => 75000,
            'status'              => 'selesai',
            'catatan'             => 'Lunas',
        ]);

        $this->assertCount(1, PenarikanSaldo::filterStatus('selesai')->get());
        $this->assertCount(0, PenarikanSaldo::filterStatus('ditolak')->get());
        $this->assertCount(1, PenarikanSaldo::cari('3201010101017777')->get());

        $row = $item->load(['nasabah', 'metodePenarikan'])->toCsvRow(1);
        $this->assertSame('Siti Scope', $row[2]);
        $this->assertSame('Transfer BNI', $row[4]);
        $this->assertSame(75000, $row[5]);
        $this->assertSame('Selesai', $row[6]);
    }
}