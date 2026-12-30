<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Seeder;
use RuntimeException;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        // Kata sandi dan secret di bawah terbaca di repo, jadi hanya untuk komputer sendiri.
        if (! app()->environment(['local', 'testing'])) {
            $this->adminHosting();

            return;
        }

        // updateOrCreate: aman dijalankan berulang (tidak membuat akun ganda).
        $admin = Admin::updateOrCreate(
            ['email' => 'admin@klikkerja.test'],
            ['name' => 'Admin KlikKerja', 'password' => 'password'], // di-hash otomatis oleh cast
        );

        // Secret tetap khusus pengembangan lokal, supaya seluruh tim bisa memakai
        // authenticator yang sama.
        $admin->forceFill(['two_factor_secret' => 'JBSWY3DPEHPK3PXP'])->save();
    }

    // Di hosting, akun Admin memakai ADMIN_EMAIL dan ADMIN_PASSWORD dari .env.
    // Kode 6 angkanya dibuat terpisah: php artisan admin:2fa email-admin
    private function adminHosting(): void
    {
        $email = (string) config('klikkerja.admin_email');
        $sandi = (string) config('klikkerja.admin_password');

        if ($email === '' || mb_strlen($sandi) < 12) {
            throw new RuntimeException('Isi ADMIN_EMAIL dan ADMIN_PASSWORD (minimal 12 karakter) di .env dulu.');
        }

        Admin::updateOrCreate(['email' => $email], ['name' => 'Admin KlikKerja', 'password' => $sandi]);
    }
}
