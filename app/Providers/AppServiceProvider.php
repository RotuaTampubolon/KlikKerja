<?php

namespace App\Providers;

use Illuminate\Support\Carbon;
use Illuminate\Support\ServiceProvider;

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
        // Nama hari, bulan, dan "2 jam yang lalu" selalu berbahasa Indonesia, apa pun isi APP_LOCALE.
        Carbon::setLocale('id');
    }
}
