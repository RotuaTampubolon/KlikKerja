<?php

namespace Tests\Support;

use App\Models\Category;
use App\Models\JobPosting;
use App\Models\Region;
use App\Models\User;

// Membuat lowongan lengkap untuk test. Nilai mana pun bisa ditimpa lewat $isi.
trait MembuatLowongan
{
    protected function buatLowongan(array $isi = []): JobPosting
    {
        $unik = uniqid();

        return JobPosting::create([
            'user_id' => $isi['user_id'] ?? User::factory()->employer()->identityVerified()->create()->id,
            'category_id' => $isi['category_id'] ?? Category::create(['name' => 'Kebersihan', 'slug' => "kategori-{$unik}"])->id,
            'region_id' => $isi['region_id'] ?? $this->buatWilayah()->id,
            'title' => 'Tukang Kebun',
            'slug' => "tukang-kebun-{$unik}",
            'description' => 'Merawat taman.',
            'worker_count' => 1,
            'job_type' => 'harian',
            'work_date' => now()->addDay()->toDateString(),
            'start_time' => '08:00',
            'end_time' => '16:00',
            'wage' => 100000,
            'wage_unit' => 'per_hari',
            'payment_method' => 'tunai',
            'payment_time' => 'setelah_pekerjaan',
            'location_detail' => 'Jalan Rahasia No. 7',
            'is_hidden' => false,
            'status' => 'active',
            ...$isi,
        ])->fresh();
    }

    protected function buatWilayah(string $type = 'province', ?int $parentId = null): Region
    {
        return Region::create(['name' => 'Wilayah Uji', 'slug' => 'wilayah-'.uniqid(), 'type' => $type, 'parent_id' => $parentId]);
    }
}
