<?php

namespace Tests;

use App\Models\Nasabah;
use Facebook\WebDriver\Chrome\ChromeOptions;
use Facebook\WebDriver\Remote\DesiredCapabilities;
use Facebook\WebDriver\Remote\RemoteWebDriver;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Hash;
use Laravel\Dusk\TestCase as BaseTestCase;
use PHPUnit\Framework\Attributes\BeforeClass;

abstract class DuskTestCase extends BaseTestCase
{
    /**
     * Prepare for Dusk test execution.
     */
    #[BeforeClass]
    public static function prepare(): void
    {
        if (! static::runningInSail()) {
            static::startChromeDriver(['--port=9515']);
            usleep(600000);
        }
    }

    /**
     * Create the RemoteWebDriver instance.
     */
    protected function driver(): RemoteWebDriver
    {
        $options = (new ChromeOptions)->addArguments(collect([
            $this->shouldStartMaximized() ? '--start-maximized' : '--window-size=1920,1080',
            '--disable-search-engine-choice-screen',
            '--disable-smooth-scrolling',
        ])->unless($this->hasHeadlessDisabled(), function (Collection $items) {
            return $items->merge([
                '--disable-gpu',
                '--headless=new',
            ]);
        })->all());

        return RemoteWebDriver::create(
            $_ENV['DUSK_DRIVER_URL'] ?? env('DUSK_DRIVER_URL') ?? 'http://localhost:9515',
            DesiredCapabilities::chrome()->setCapability(
                ChromeOptions::CAPABILITY, $options
            )
        );
    }

    /**
     * Buat akun pengguna uji unik berdasarkan role.
     */
    protected function buatAkun(string $role = 'Admin', array $override = []): Nasabah
    {
        $suffix = str_replace('.', '', uniqid('', true));

        return Nasabah::create(array_merge([
            'nama'     => "{$role} Dusk {$suffix}",
            'email'    => strtolower($role) . ".dusk.{$suffix}@ecobank.test",
            'password' => Hash::make('password'),
            'role'     => $role,
            'status'   => 'Aktif',
            'nik'      => (string) random_int(1000000000000000, 9999999999999999),
            'alamat'   => 'Jl. EcoBank Uji No. 1',
            'no_hp'    => '081234567890',
            'rw'       => '01',
            'saldo'    => 0,
        ], $override));
    }

    protected function buatAdmin(array $override = []): Nasabah
    {
        return $this->buatAkun('Admin', $override);
    }

    protected function buatPetugas(array $override = []): Nasabah
    {
        return $this->buatAkun('Petugas', $override);
    }

    protected function buatNasabahAkun(array $override = []): Nasabah
    {
        return $this->buatAkun('Nasabah', $override);
    }
}
