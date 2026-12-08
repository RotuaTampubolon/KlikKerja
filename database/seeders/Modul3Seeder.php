<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Region;
use Illuminate\Database\Seeder;

class Modul3Seeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Kebersihan', 'slug' => 'kebersihan', 'description' => 'Pekerjaan cleaning service, bersih rumah, dan kebersihan lingkungan.'],
            ['name' => 'Konstruksi', 'slug' => 'konstruksi', 'description' => 'Pekerjaan bangunan, tukang, dan renovasi.'],
            ['name' => 'Pertanian', 'slug' => 'pertanian', 'description' => 'Pekerjaan pertanian, perkebunan, dan panen.'],
            ['name' => 'Kuliner', 'slug' => 'kuliner', 'description' => 'Pekerjaan memasak, dapur, dan pelayanan makanan.'],
            ['name' => 'Transportasi', 'slug' => 'transportasi', 'description' => 'Pekerjaan pengantaran dan transportasi.'],
            ['name' => 'Jasa Rumah Tangga', 'slug' => 'jasa-rumah-tangga', 'description' => 'Pekerjaan asisten rumah tangga dan jasa rumah tangga.'],
            ['name' => 'Perdagangan', 'slug' => 'perdagangan', 'description' => 'Pekerjaan penjaga toko, penjualan, dan perdagangan.'],
            ['name' => 'Lainnya', 'slug' => 'lainnya', 'description' => 'Kategori pekerjaan informal lainnya.'],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(
                ['slug' => $category['slug']],
                $category
            );
        }

        $province = Region::updateOrCreate(
            ['slug' => 'sumatera-utara'],
            [
                'name' => 'Sumatera Utara',
                'type' => 'province',
                'parent_id' => null,
            ]
        );

        $regions = [
            ['name' => 'Medan', 'slug' => 'medan', 'type' => 'city'],
            ['name' => 'Deli Serdang', 'slug' => 'deli-serdang', 'type' => 'regency'],
            ['name' => 'Binjai', 'slug' => 'binjai', 'type' => 'city'],
            ['name' => 'Karo', 'slug' => 'karo', 'type' => 'regency'],
            ['name' => 'Toba', 'slug' => 'toba', 'type' => 'regency'],
            ['name' => 'Samosir', 'slug' => 'samosir', 'type' => 'regency'],
            ['name' => 'Tapanuli Utara', 'slug' => 'tapanuli-utara', 'type' => 'regency'],
            ['name' => 'Humbang Hasundutan', 'slug' => 'humbang-hasundutan', 'type' => 'regency'],
            ['name' => 'Pematangsiantar', 'slug' => 'pematangsiantar', 'type' => 'city'],
            ['name' => 'Asahan', 'slug' => 'asahan', 'type' => 'regency'],
        ];

        foreach ($regions as $region) {
            Region::updateOrCreate(
                ['slug' => $region['slug']],
                [
                    'name' => $region['name'],
                    'type' => $region['type'],
                    'parent_id' => $province->id,
                ]
            );
        }
    }
}