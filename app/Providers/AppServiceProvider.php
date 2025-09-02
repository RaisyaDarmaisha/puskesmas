<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Carbon\Carbon;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
         // Set Carbon ke bahasa Indonesia
        Carbon::setLocale('id');

        // Tambahkan macro custom untuk mengganti "0 detik yang lalu" jadi "baru saja"
        Carbon::macro('diffForHumansNice', function () {
            $diff = $this->diffForHumans();
            return $diff === '0 detik yang lalu' ? 'baru saja' : $diff;
        });
    }
}
