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

// Dua akun dan beberapa lowongan contoh untuk mencoba alur lamaran seorang diri. Tidak ikut DatabaseSeeder; jalankan:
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

        // [slug, judul, kategori, wilayah, uraian, orang, jenis, mulai, selesai, upah, satuan]
        $lowongan = [
            ['demo-tukang-kebun', 'Tukang Kebun Harian', 'kebersihan', 'medan', 'Memotong rumput dan merapikan taman rumah.', 1, 'harian', '08:00', '16:00', 120000, 'per_hari'],
            ['demo-penjaga-warung', 'Penjaga Warung Kelontong', 'perdagangan', 'medan', 'Melayani pembeli, menata barang, dan mencatat penjualan.', 1, 'penuh_waktu', '07:00', '15:00', 1800000, 'per_bulan'],
            ['demo-tukang-cat', 'Tukang Cat Rumah', 'konstruksi', 'binjai', 'Mengecat ulang dinding luar rumah satu lantai. Cat dan alat disediakan.', 2, 'kontrak', '08:00', '17:00', 1500000, 'per_pekerjaan'],
            ['demo-bantu-masak', 'Bantu Masak Katering', 'kuliner', 'medan', 'Menyiapkan bahan dan mengemas nasi kotak untuk acara.', 3, 'harian', '05:00', '11:00', 100000, 'per_hari'],
            ['demo-panen-jagung', 'Pekerja Panen Jagung', 'pertanian', 'karo', 'Memanen dan mengangkut jagung ke tepi jalan.', 6, 'harian', '07:00', '15:00', 110000, 'per_hari'],
            ['demo-kurir', 'Pengantar Galon dan Gas', 'transportasi', 'deli-serdang', 'Mengantar galon dan gas ke pelanggan sekitar. Kendaraan disediakan.', 1, 'paruh_waktu', '09:00', '14:00', 15000, 'per_jam'],
            ['demo-art', 'Asisten Rumah Tangga Pulang Hari', 'jasa-rumah-tangga', 'medan', 'Mencuci, menyetrika, dan membersihkan rumah.', 1, 'paruh_waktu', '08:00', '13:00', 1200000, 'per_bulan'],
            ['demo-angkut', 'Bantu Angkut Pindahan', 'lainnya', 'pematangsiantar', 'Mengangkat perabot dari rumah lama ke truk, lalu ke rumah baru.', 4, 'harian', '08:00', '14:00', 130000, 'per_hari'],
        ];

        foreach ($lowongan as $i => [$slug, $judul, $kategori, $wilayah, $uraian, $orang, $jenis, $mulai, $selesai, $upah, $satuan]) {
            JobPosting::firstOrCreate(['slug' => $slug], [
                'user_id' => $pemberi->id,
                'category_id' => Category::where('slug', $kategori)->firstOrFail()->id,
                'region_id' => Region::where('slug', $wilayah)->firstOrFail()->id,
                'title' => $judul,
                'description' => $uraian,
                'worker_count' => $orang,
                'job_type' => $jenis,
                'work_date' => now()->addDays(7 + $i)->toDateString(),
                'start_time' => $mulai,
                'end_time' => $selesai,
                'wage' => $upah,
                'wage_unit' => $satuan,
                'payment_method' => 'tunai',
                'payment_time' => $satuan === 'per_bulan' ? 'bulanan' : 'setelah_pekerjaan',
                'location_detail' => 'Alamat contoh',
                'is_hidden' => false,
                'status' => 'active',
            ]);
        }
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
