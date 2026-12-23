<?php

namespace App\Console\Commands;

use App\Models\Nasabah;
use Illuminate\Console\Command;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class RotateDemoPasswords extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'ecobank:rotate-demo-passwords
                            {--password= : Tetapkan password baru yang sama untuk semua akun default (minimal 12 karakter)}
                            {--dry-run : Hanya tampilkan akun yang masih memakai password default tanpa mengubah database}';

    /**
     * The console command description.
     */
    protected $description = 'Ganti password semua akun demo/seeder yang masih menggunakan password default "password" untuk keamanan production';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $customPassword = $this->option('password');

        if ($customPassword !== null && strlen($customPassword) < 12) {
            $this->error('Opsi --password minimal harus 12 karakter.');
            return self::FAILURE;
        }

        $vulnerable = $this->akunDenganPasswordDefault();

        if ($vulnerable->isEmpty()) {
            $this->info('Aman: Tidak ada akun yang masih menggunakan password default "password".');
            return self::SUCCESS;
        }

        $this->warn("Ditemukan {$vulnerable->count()} akun yang masih memakai password default \"password\".");

        if ($this->option('dry-run')) {
            $this->tampilkanDaftar($vulnerable);
        } else {
            $this->gantiPassword($vulnerable, $customPassword);
        }

        return self::SUCCESS;
    }

    /** Akun yang password-nya masih "password". */
    private function akunDenganPasswordDefault(): Collection
    {
        return Nasabah::all()->filter(
            fn (Nasabah $user) => !empty($user->password) && Hash::check('password', $user->password)
        );
    }

    private function tampilkanDaftar(Collection $akun): void
    {
        $this->table(
            ['ID', 'Nama', 'Email', 'Role'],
            $akun->map(fn ($u) => [$u->id, $u->nama, $u->email, $u->role])->all()
        );
        $this->line('Jalankan tanpa --dry-run untuk mengganti password akun-akun di atas.');
    }

    private function gantiPassword(Collection $akun, ?string $customPassword): void
    {
        $rows = $akun->map(function (Nasabah $user) use ($customPassword) {
            $newPassword = $customPassword ?? Str::password(16, true, true, true, false);
            $user->password = Hash::make($newPassword);
            $user->save();

            return [$user->id, $user->email, $user->role, $newPassword];
        })->values()->all();

        $this->info('Berhasil memperbarui password akun demo berikut (simpan kredensial ini dengan aman):');
        $this->table(['ID', 'Email', 'Role', 'Password Baru'], $rows);
    }
}
