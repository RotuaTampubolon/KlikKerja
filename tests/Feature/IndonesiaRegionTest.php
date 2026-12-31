<?php

namespace Tests\Feature;

use App\Models\Region;
use App\Models\User;
use Database\Seeders\IndonesiaRegionSeeder;
use Database\Seeders\MedanDistrictSeeder;
use Database\Seeders\MedanVillageSeeder;
use Database\Seeders\Modul3Seeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Support\MembuatLowongan;
use Tests\TestCase;

// Wilayah se-Indonesia: provinsi dan kabupaten/kota, ditambah kecamatan dan kelurahan Medan.
class IndonesiaRegionTest extends TestCase
{
    use MembuatLowongan;
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    private function wilayah(string $slug): Region
    {
        return Region::where('slug', $slug)->firstOrFail();
    }

    public function test_seeder_melengkapi_wilayah_tanpa_mengubah_yang_sudah_ada(): void
    {
        $this->seed([Modul3Seeder::class, MedanDistrictSeeder::class, MedanVillageSeeder::class]);
        $lama = Region::orderBy('id')->get(['id', 'name', 'slug', 'type', 'parent_id'])->toArray();

        $this->seed(IndonesiaRegionSeeder::class);
        $this->seed(IndonesiaRegionSeeder::class); // aman dijalankan berulang

        $this->assertSame(38, Region::where('type', 'province')->count());
        $this->assertSame(416, Region::where('type', 'regency')->count());
        $this->assertSame(98, Region::where('type', 'city')->count());
        $this->assertSame($lama, Region::whereIn('id', array_column($lama, 'id'))->orderBy('id')
            ->get(['id', 'name', 'slug', 'type', 'parent_id'])->toArray());
    }

    public function test_nama_yang_sama_dibedakan_dan_induknya_benar(): void
    {
        $this->seed(IndonesiaRegionSeeder::class);

        $jawaBarat = $this->wilayah('jawa-barat');
        $this->assertSame($jawaBarat->id, $this->wilayah('kota-bandung')->parent_id);
        $this->assertSame($jawaBarat->id, $this->wilayah('kabupaten-bandung')->parent_id);
        $this->assertSame('Kota Jambi', $this->wilayah('kota-jambi')->name); // provinsinya juga bernama Jambi
        $this->assertSame('Surabaya', $this->wilayah('surabaya')->name);
    }

    public function test_pilihan_pencarian_dikelompokkan_per_provinsi_tanpa_kecamatan(): void
    {
        $provinsi = $this->buatWilayah('province');
        $kota = $this->buatWilayah('city', $provinsi->id);
        $kecamatan = $this->buatWilayah('district', $kota->id);
        $job = $this->buatLowongan(['region_id' => $kecamatan->id, 'title' => 'Lowongan di kecamatan']);

        foreach ([route('beranda'), route('job-postings.public.index')] as $url) {
            $this->get($url)
                ->assertSee('<optgroup label="'.e($provinsi->name).'">', false)
                ->assertSee('Semua '.$provinsi->name)
                ->assertSee('<option value="'.$kota->id.'"', false)
                ->assertDontSee('<option value="'.$kecamatan->id.'"', false);
        }

        // Memilih provinsi atau kota tetap menemukan lowongan di kecamatannya.
        $this->get(route('job-postings.public.index', ['region' => $provinsi->id]))->assertSee($job->title);
        $this->get(route('job-postings.public.index', ['region' => $kota->id]))->assertSee($job->title);
    }

    public function test_formulir_mengingat_wilayah_tanpa_menelusuri_semua_wilayah(): void
    {
        $provinsi = $this->buatWilayah('province');
        $kota = $this->buatWilayah('city', $provinsi->id);
        $jalur = 'data-jalur="['.$provinsi->id.','.$kota->id.']"';
        $pemberi = User::factory()->employer()->identityVerified()->create();
        $this->actingAs($pemberi);

        $this->withSession(['_old_input' => ['region_id' => $kota->id]])
            ->get(route('job-postings.create'))->assertSee($jalur, false);

        $pemberi->employerProfile()->create(['account_type' => 'individual', 'display_name' => 'Sari', 'region_id' => $kota->id]);
        $this->get(route('profile.show'))->assertSee($jalur, false);
    }

    public function test_edit_lowongan_tidak_menghilangkan_kecamatan_yang_sudah_dipilih(): void
    {
        $kota = $this->buatWilayah('city', $this->buatWilayah('province')->id);
        $kecamatan = $this->buatWilayah('district', $kota->id);
        $pemberi = User::factory()->employer()->identityVerified()->create();
        $job = $this->buatLowongan(['user_id' => $pemberi->id, 'region_id' => $kecamatan->id]);

        $this->actingAs($pemberi)->get(route('job-postings.edit', $job))
            ->assertSee('name="region_id" value="'.$kecamatan->id.'"', false)
            ->assertSee('data-jalur="['.$kota->parent_id.','.$kota->id.','.$kecamatan->id.']"', false);
    }
}
