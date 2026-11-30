<?php

namespace Database\Seeders;

use App\Models\Region;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class MedanVillageSeeder extends Seeder
{
    public function run(): void
    {
        $file = database_path('seeders/data/medan-villages.json');

        if (! file_exists($file)) {
            throw new RuntimeException('File data kelurahan Medan tidak ditemukan.');
        }

        $data = json_decode(file_get_contents($file), true);

        if (! is_array($data) || count($data) !== 21) {
            throw new RuntimeException('Data kecamatan tidak valid.');
        }

        $totalVillages = array_sum(array_map(
            fn ($district) => count($district['villages'] ?? []),
            $data
        ));

        if ($totalVillages !== 151) {
            throw new RuntimeException('Jumlah kelurahan tidak sesuai. Seharusnya 151.');
        }

        $medan = Region::where('slug', 'medan')
            ->where('type', 'city')
            ->first();

        if (! $medan) {
            throw new RuntimeException('Kota Medan tidak ditemukan. Jalankan Modul3Seeder terlebih dahulu.');
        }

        DB::transaction(function () use ($data, $medan) {
            foreach ($data as $districtData) {
                $district = Region::where('parent_id', $medan->id)
                    ->where('type', 'district')
                    ->where('slug', $districtData['district_slug'])
                    ->first();

                if (! $district) {
                    throw new RuntimeException(
                        'Kecamatan tidak ditemukan: '.$districtData['district']
                    );
                }

                foreach ($districtData['villages'] as $villageData) {
                    Region::updateOrCreate(
                        ['slug' => $villageData['slug']],
                        [
                            'name' => $villageData['name'],
                            'type' => 'village',
                            'parent_id' => $district->id,
                        ]
                    );
                }
            }
        });

        $this->command->info('Seeder kelurahan Medan berhasil dijalankan.');
        $this->command->info('Jumlah kecamatan: 21');
        $this->command->info('Jumlah kelurahan diproses: 151');
    }
}