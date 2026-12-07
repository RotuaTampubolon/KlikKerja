<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
     public function run(): void
    {
        // ... blok pengaman APP_ENV=local yang sudah ada, tidak diubah ...

        // updateOrCreate: aman dijalankan berulang (tidak membuat akun ganda).
        $admin = Admin::updateOrCreate(
            ['email' => 'admin@klikkerja.test'],
            ['name' => 'Admin KlikKerja', 'password' => 'password'], // di-hash otomatis oleh cast
        );

        // Secret tetap khusus pengembangan lokal, supaya seluruh tim bisa memakai
        // authenticator yang sama. Jangan pernah dipakai di production (blok environment
        // di atas memastikan seeder ini tidak jalan di luar lokal).
        $admin->forceFill(['two_factor_secret' => 'JBSWY3DPEHPK3PXP'])->save();
    }
}
