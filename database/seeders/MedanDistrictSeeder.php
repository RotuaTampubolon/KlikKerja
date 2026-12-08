<?php

namespace Database\Seeders;

use App\Models\Region;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class MedanDistrictSeeder extends Seeder
{
    public function run(): void
    {
        $medan = Region::where('slug', 'medan')->firstOrFail();

        $districts = [
            'Medan Kota',
            'Medan Sunggal',
            'Medan Helvetia',
            'Medan Denai',
            'Medan Barat',
            'Medan Deli',
            'Medan Tuntungan',
            'Medan Belawan',
            'Medan Amplas',
            'Medan Area',
            'Medan Johor',
            'Medan Marelan',
            'Medan Labuhan',
            'Medan Tembung',
            'Medan Maimun',
            'Medan Polonia',
            'Medan Baru',
            'Medan Perjuangan',
            'Medan Petisah',
            'Medan Timur',
            'Medan Selayang',
        ];

        foreach ($districts as $name) {
            Region::updateOrCreate(
                ['slug' => Str::slug($name)],
                [
                    'name' => $name,
                    'type' => 'district',
                    'parent_id' => $medan->id,
                ]
            );
        }
    }
}