<?php

namespace Database\Seeders;

use App\Models\Region;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RuntimeException;

// 38 provinsi dan 514 kabupaten/kota se-Indonesia. Aman dijalankan berulang; wilayah yang sudah ada tidak diubah:
//   php artisan db:seed --class=IndonesiaRegionSeeder
// Data dari idn-area-data (lisensi MIT), mengacu pada Kepmendagri Nomor 300.2.2-2138 Tahun 2025.
class IndonesiaRegionSeeder extends Seeder
{
    public function run(): void
    {
        $provinsi = $this->baca('provinces.csv', 38);
        $daerah = $this->baca('regencies.csv', 514);

        // "Kota Medan" ditulis "Medan". Awalan hanya dipertahankan kalau namanya kembar,
        // misalnya Kota/Kabupaten Bandung, atau Kota Jambi di Provinsi Jambi.
        $jumlahNama = array_count_values([
            ...array_column($provinsi, 'name'),
            ...array_map(fn (array $d) => $this->tanpaAwalan($d['name']), $daerah),
        ]);

        DB::transaction(function () use ($provinsi, $daerah, $jumlahNama) {
            $induk = [];

            foreach ($provinsi as $p) {
                $induk[$p['code']] = Region::firstOrCreate(
                    ['type' => 'province', 'name' => $p['name']],
                    ['slug' => Str::slug($p['name'])],
                )->id;
            }

            foreach ($daerah as $d) {
                $pendek = $this->tanpaAwalan($d['name']);
                $nama = $jumlahNama[$pendek] === 1 ? $pendek : $d['name'];

                Region::firstOrCreate([
                    'type' => str_starts_with($d['name'], 'Kota ') ? 'city' : 'regency',
                    'name' => $nama,
                    'parent_id' => $induk[$d['province_code']],
                ], ['slug' => Str::slug($nama)]);
            }
        });
    }

    private function tanpaAwalan(string $nama): string
    {
        return preg_replace('/^(Kabupaten|Kota) /', '', $nama);
    }

    // Membaca CSV menjadi daftar baris berkunci nama kolom.
    private function baca(string $berkas, int $jumlah): array
    {
        $baris = array_map(
            fn (string $isi) => str_getcsv($isi, escape: ''),
            file(database_path('seeders/data/'.$berkas), FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES)
        );
        $kolom = array_shift($baris);

        if (count($baris) !== $jumlah) {
            throw new RuntimeException("Data {$berkas} tidak lengkap. Seharusnya {$jumlah} baris.");
        }

        return array_map(fn (array $isi) => array_combine($kolom, $isi), $baris);
    }
}
