<?php

namespace Tests\Browser;

use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class AuthTest extends DuskTestCase
{
    public function test_halaman_login_dapat_diakses(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->logout()
                ->visit('/login')
                ->assertSee('Selamat Datang Kembali')
                ->assertSee('Masuk ke EcoBank');
        });
    }

    public function test_login_admin_berhasil_redirect_ke_dashboard(): void
    {
        $admin = $this->buatAdmin();

        $this->browse(function (Browser $browser) use ($admin) {
            $browser->logout()
                ->visit('/login')
                ->type('email', $admin->email)
                ->type('password', 'password')
                ->press('Masuk ke EcoBank')
                ->waitForLocation('/admin/dashboard')
                ->assertSee('Dashboard Utama');
        });
    }

    public function test_login_kredensial_salah_menampilkan_error(): void
    {
        $admin = $this->buatAdmin();

        $this->browse(function (Browser $browser) use ($admin) {
            $browser->logout()
                ->visit('/login')
                ->type('email', $admin->email)
                ->type('password', 'salah-password')
                ->press('Masuk ke EcoBank')
                ->waitForText('Kombinasi email dan password tidak sesuai.')
                ->assertPathIs('/login');
        });
    }

    public function test_register_nasabah_baru_berhasil(): void
    {
        $suffix = str_replace('.', '', uniqid('', true));
        $email = "nasabah.reg.{$suffix}@ecobank.test";
        $nik = (string) random_int(1000000000000000, 9999999999999999);

        $this->browse(function (Browser $browser) use ($email, $nik) {
            $browser->logout()
                ->visit('/register')
                ->assertSee('Pendaftaran Nasabah Baru')
                ->type('name', 'Nasabah Baru Dusk')
                ->type('email', $email)
                ->type('nik', $nik)
                ->type('no_hp', '081234567890')
                ->type('rw', '04')
                ->type('alamat', 'Jl. Mawar No. 99')
                ->type('password', 'password123')
                ->type('password_confirmation', 'password123')
                ->press('Daftar Akun Baru')
                ->waitForLocation('/pengumuman')
                ->assertSee('Pendaftaran akun EcoBank berhasil!');
        });
    }

    public function test_nasabah_ditolak_mengakses_panel_admin(): void
    {
        $nasabah = $this->buatNasabahAkun();

        $this->browse(function (Browser $browser) use ($nasabah) {
            $browser->loginAs($nasabah)
                ->visit('/admin/dashboard')
                ->assertSee('Akses Dibatasi');
        });
    }

    public function test_logout_mengembalikan_ke_halaman_login(): void
    {
        $admin = $this->buatAdmin();

        $this->browse(function (Browser $browser) use ($admin) {
            $browser->loginAs($admin)
                ->visit('/admin/dashboard')
                ->click('#userMenuBtn')
                ->waitFor('#userDropdown.open')
                ->press('Keluar dari Akun')
                ->waitForLocation('/login')
                ->assertSee('Anda telah berhasil keluar dari sistem.');
        });
    }
}
