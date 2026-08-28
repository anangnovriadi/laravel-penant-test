<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Laravel\Pennant\Feature;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Flag boolean sederhana - default mati
        Feature::define('dark-mode', false);

        // Rich value - flag yang menyimpan string, bukan boolean
        Feature::define('announcement', 'Selamat datang di demo Laravel Pennant!');

        // Lottery - aktif untuk 50% visitor secara acak
        Feature::define('new-dashboard', fn (): \Illuminate\Support\Lottery => \Illuminate\Support\Lottery::odds(0.5));

        // Flag untuk halaman /test - card kedua tersembunyi sampai flag diaktifkan
        Feature::define('test-card', false);
    }
}
