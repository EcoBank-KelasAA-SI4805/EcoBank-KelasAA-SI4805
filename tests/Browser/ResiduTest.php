<?php

namespace Tests\Browser;

use App\Models\JenisResidu;
use App\Models\Residu;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class ResiduTest extends DuskTestCase
{
    private function buatJenisResidu(array $override = []): JenisResidu
    {
        return JenisResidu::create(array_merge([
            'nama'            => 'Jenis Residu Dusk ' . uniqid(),
            'alasan'          => 'Alasan uji pencatatan residu',
            'cara_penanganan' => 'TPA',
            'biaya_per_kg'    => 2000,
        ], $override));
    }

    private function buatResidu(JenisResidu $jenis, array $override = []): Residu
    {
        $berat = (float) ($override['berat_kg'] ?? 10.0);
        $biaya = (float) $jenis->biaya_per_kg;

        return Residu::create(array_merge([
            'tanggal'         => now()->toDateString(),
            'id_jenis_residu' => $jenis->id,
            'berat_kg'        => $berat,
            'asal'            => 'RT 01 / RW 01 Dusk ' . uniqid(),
            'biaya_per_kg'    => $biaya,
            'total_biaya'     => Residu::hitungTotalBiaya($berat, $biaya),
            'status'          => 'ditampung',
        ], $override));
    }

    public function test_melihat_daftar_dan_filter_residu(): void
    {
        $admin = $this->buatAdmin();
        $jenisA = $this->buatJenisResidu(['nama' => 'Residu Filter A ' . uniqid()]);
        $jenisB = $this->buatJenisResidu(['nama' => 'Residu Filter B ' . uniqid()]);
        $residuA = $this->buatResidu($jenisA, ['asal' => 'Wilayah Filter A ' . uniqid()]);
        $residuB = $this->buatResidu($jenisB, ['asal' => 'Wilayah Filter B ' . uniqid()]);

        $this->browse(function (Browser $browser) use ($admin, $jenisA, $residuA, $residuB) {
            $browser->loginAs($admin)
                ->visit('/residu')
                ->assertSee('Pencatatan Sampah Residu')
                ->assertSee($residuA->asal)
                ->select('id_jenis_residu', (string) $jenisA->id)
                ->press('Filter Data')
                ->assertSee($residuA->asal)
                ->assertDontSee($residuB->asal);
        });
    }

    public function test_catat_residu_baru_dengan_preview_otomatis(): void
    {
        $admin = $this->buatAdmin();
        $jenis = $this->buatJenisResidu(['biaya_per_kg' => 2500]);
        $asal = 'RT 05 / RW 03 Dusk ' . uniqid();
        $tanggal = now()->toDateString();

        $this->browse(function (Browser $browser) use ($admin, $jenis, $asal, $tanggal) {
            $browser->loginAs($admin)
                ->visit('/residu')
                ->clickLink('Catat Residu Baru')
                ->assertPathIs('/residu/create')
                ->script("document.getElementById('tanggal').value = '{$tanggal}';");

            $browser->select('id_jenis_residu', (string) $jenis->id)
                ->type('berat_kg', '4')
                ->type('asal', $asal)
                ->waitFor('#preview-total')
                ->assertSeeIn('#preview-nilai', 'Rp 10.000')
                ->press('Simpan Pencatatan Residu')
                ->waitForLocation('/residu')
                ->assertSee('Data residu berhasil dicatat.')
                ->assertSee($asal)
                ->assertSee('Rp 10.000');
        });
    }

    public function test_detail_dan_edit_residu_recalculate_total_biaya(): void
    {
        $admin = $this->buatAdmin();
        $jenis = $this->buatJenisResidu(['biaya_per_kg' => 2000]);
        $residu = $this->buatResidu($jenis, ['berat_kg' => 5.0]);
        $asalBaru = 'Lokasi Update Dusk ' . uniqid();

        $this->browse(function (Browser $browser) use ($admin, $residu, $asalBaru) {
            $browser->loginAs($admin)
                ->visit('/residu/' . $residu->id)
                ->assertSee('Detail Catatan Residu')
                ->assertSee($residu->asal)
                ->clickLink('Edit Catatan')
                ->assertPathIs('/residu/' . $residu->id . '/edit')
                ->clear('berat_kg')
                ->type('berat_kg', '12')
                ->clear('asal')
                ->type('asal', $asalBaru)
                ->select('status', 'diangkut')
                ->press('Perbarui Data Residu')
                ->waitForLocation('/residu')
                ->assertSee('Data residu berhasil diperbarui.')
                ->assertSee($asalBaru)
                ->assertSee('Rp 24.000')
                ->assertSee('Diangkut');
        });
    }

    public function test_hapus_residu_ditampung_berhasil(): void
    {
        $admin = $this->buatAdmin();
        $jenis = $this->buatJenisResidu();
        $residu = $this->buatResidu($jenis, ['status' => 'ditampung']);

        $this->browse(function (Browser $browser) use ($admin, $residu) {
            $browser->loginAs($admin)
                ->visit('/residu')
                ->assertSee($residu->asal)
                ->click("form[action\$=\"/residu/{$residu->id}\"] button[type=\"submit\"]")
                ->acceptDialog()
                ->waitForText('Data residu berhasil dihapus.')
                ->assertDontSee($residu->asal);
        });
    }

    public function test_residu_diangkut_tidak_menampilkan_tombol_hapus(): void
    {
        $admin = $this->buatAdmin();
        $jenis = $this->buatJenisResidu();
        $residu = $this->buatResidu($jenis, ['status' => 'diangkut']);

        $this->browse(function (Browser $browser) use ($admin, $residu) {
            $browser->loginAs($admin)
                ->visit('/residu')
                ->assertSee($residu->asal)
                ->assertMissing("form[action\$=\"/residu/{$residu->id}\"]");
        });
    }
}
