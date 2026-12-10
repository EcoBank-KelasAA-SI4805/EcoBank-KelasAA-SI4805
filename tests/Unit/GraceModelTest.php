<?php

namespace Tests\Unit;

use App\Models\MetodePenarikan;
use App\Models\Nasabah;
use App\Models\PenarikanSaldo;
use App\Models\Reward;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GraceModelTest extends TestCase
{
    use RefreshDatabase;

    public function test_metode_penarikan_helper_kategori_dan_relasi(): void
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

        $this->assertSame('E-Wallet', $ewallet->kategoriLabel());
        $this->assertSame('cat-ewallet', $ewallet->kategoriClass());

        $this->assertSame('Kasir Tunai', $tunai->kategoriLabel());
        $this->assertSame('cat-tunai', $tunai->kategoriClass());
        $this->assertFalse($tunai->status_aktif);
    }

    public function test_penarikan_saldo_helper_status_dan_bisa_dibatalkan(): void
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
            'diajukan'  => ['Diajukan', 'pending', true],
            'disetujui' => ['Disetujui', 'info', false],
            'ditolak'   => ['Ditolak', 'danger', false],
            'selesai'   => ['Selesai', 'success', false],
        ];

        foreach ($cases as $status => [$label, $class, $canCancel]) {
            $item = PenarikanSaldo::create([
                'nasabah_id'          => $nasabah->id,
                'metode_penarikan_id' => $metode->id,
                'jumlah'              => 50000,
                'status'              => $status,
            ]);

            $this->assertSame($label, $item->statusLabel());
            $this->assertSame($class, $item->statusClass());
            $this->assertSame($canCancel, $item->bisaDibatalkan());
        }

        $this->assertCount(4, $nasabah->penarikanSaldo);
        $this->assertCount(4, $metode->penarikanSaldo);
    }

    public function test_reward_model_casting_dan_fillable(): void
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
    }
}
