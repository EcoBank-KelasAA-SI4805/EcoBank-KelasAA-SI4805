<?php

namespace App\Providers;

use Illuminate\Pagination\Paginator;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Tidak ada service binding khusus yang perlu didaftarkan saat ini.
    }

    public function boot(): void
    {
        Paginator::useBootstrapFive();
    }
}
