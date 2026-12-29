<?php

namespace App\Providers;

use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Notifications\Messages\MailMessage;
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

        // Isi email verifikasi. Tautan ($url) tetap dibuat Laravel dan berlaku 60 menit.
        VerifyEmail::toMailUsing(fn (object $notifiable, string $url) => (new MailMessage)
            ->subject('Verifikasi email KlikKerja')
            ->greeting("Halo, {$notifiable->name}.")
            ->line('Terima kasih sudah mendaftar di KlikKerja. Klik tombol di bawah untuk memastikan email ini milik Anda.')
            ->action('Verifikasi email', $url)
            ->line('Tautan ini berlaku 60 menit. Jika Anda tidak merasa mendaftar, abaikan email ini.')
            ->salutation('Salam, KlikKerja'));

        // Isi email lupa kata sandi. Masa berlakunya diatur di config/auth.php (passwords.users.expire).
        ResetPassword::toMailUsing(fn (object $notifiable, string $token) => (new MailMessage)
            ->subject('Atur ulang kata sandi KlikKerja')
            ->greeting("Halo, {$notifiable->name}.")
            ->line('Kami menerima permintaan untuk membuat kata sandi baru di akun Anda.')
            ->action('Buat kata sandi baru', route('password.reset', ['token' => $token, 'email' => $notifiable->getEmailForPasswordReset()]))
            ->line('Tautan ini berlaku 60 menit. Jika Anda tidak memintanya, abaikan email ini. Kata sandi Anda tidak berubah.')
            ->salutation('Salam, KlikKerja'));
    }
}
