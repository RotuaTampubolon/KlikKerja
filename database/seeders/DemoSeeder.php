<?php

namespace Database\Seeders;

use App\Enums\Role;
use App\Enums\VerificationStatus;
use App\Models\Category;
use App\Models\JobPosting;
use App\Models\Region;
use App\Models\User;
use Illuminate\Database\Seeder;
use RuntimeException;

// Dua akun siap pakai untuk mencoba alur lamaran seorang diri. Tidak ikut DatabaseSeeder; jalankan:
//   php artisan db:seed --class=DemoSeeder
class DemoSeeder extends Seeder
{
    public function run(): void
    {
        // Kata sandinya diketahui umum, jadi hanya untuk komputer sendiri.
        if (! app()->environment(['local', 'testing'])) {
            throw new RuntimeException('DemoSeeder hanya boleh dijalankan di lingkungan lokal.');
        }

        $pencari = $this->akun('pencari@klikkerja.test', 'Budi Pencari', Role::Seeker, '6281200000001');
        $pencari->seekerProfile()->updateOrCreate([], ['summary' => 'Terbiasa membersihkan rumah dan merawat taman.']);

        $pemberi = $this->akun('pemberi@klikkerja.test', 'Sari Pemberi', Role::Employer, '6281200000002');

        JobPosting::firstOrCreate(['slug' => 'demo-tukang-kebun'], [
            'user_id' => $pemberi->id,
            'category_id' => Category::where('slug', 'kebersihan')->firstOrFail()->id,
            'region_id' => Region::where('slug', 'medan')->firstOrFail()->id,
            'title' => 'Tukang Kebun Harian',
            'description' => 'Memotong rumput dan merapikan taman rumah.',
            'worker_count' => 1,
            'job_type' => 'harian',
            'work_date' => now()->addWeek()->toDateString(),
            'start_time' => '08:00',
            'end_time' => '16:00',
            'wage' => 120000,
            'wage_unit' => 'per_hari',
            'payment_method' => 'tunai',
            'payment_time' => 'setelah_pekerjaan',
            'location_detail' => 'Alamat contoh, Medan',
            'is_hidden' => false,
            'status' => 'active',
        ]);
    }

    private function akun(string $email, string $nama, Role $peran, string $wa): User
    {
        $user = User::firstOrNew(['email' => $email]);
        $user->forceFill([
            'name' => $nama,
            'password' => 'password', // di-hash otomatis oleh cast
            'email_verified_at' => now(),
            'role' => $peran,
            'verification_status' => VerificationStatus::Verified,
            'whatsapp_number' => $wa,
        ])->save();

        return $user;
    }
}
