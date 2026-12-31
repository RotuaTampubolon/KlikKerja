<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(AdminSeeder::class);

        // Akun percobaan hanya untuk komputer sendiri.
        if (app()->environment(['local', 'testing']) && ! User::where('email', 'test@example.com')->exists()) {
            User::factory()->create([
                'name' => 'Test User',
                'email' => 'test@example.com',
            ]);
        }

        $this->call([
            Modul3Seeder::class,
            IndonesiaRegionSeeder::class,
            MedanDistrictSeeder::class,
            MedanVillageSeeder::class,
            ContentSeeder::class,
        ]);
    }
}