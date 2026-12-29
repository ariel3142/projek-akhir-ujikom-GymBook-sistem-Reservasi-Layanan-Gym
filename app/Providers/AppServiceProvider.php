<?php

namespace App\Providers;

use Carbon\Carbon;
use Illuminate\Support\ServiceProvider;

/**
 * Service provider utama aplikasi GymBook.
 */
class AppServiceProvider extends ServiceProvider
{
    /**
     * Mendaftarkan binding layanan ke dalam service container.
     */
    public function register(): void
    {
        //
    }

    /**
     * Menginisialisasi konfigurasi global saat aplikasi dijalankan.
     */
    public function boot(): void
    {
        // Pastikan format tanggal Carbon menggunakan bahasa Indonesia.
        Carbon::setLocale('id');
    }
}
