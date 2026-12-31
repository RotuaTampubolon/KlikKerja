<?php

namespace App\Providers;

use App\Services\Verification\VerificationNotifier;
use App\Services\Verification\WebVerificationNotifier;
use Illuminate\Support\ServiceProvider;

// Mendaftarkan service modul Verifikasi ke "container" Laravel.
class VerificationServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Pemberitahuan hasil verifikasi masuk ke halaman Notifikasi pengguna.
        $this->app->bind(VerificationNotifier::class, WebVerificationNotifier::class);
    }
}
