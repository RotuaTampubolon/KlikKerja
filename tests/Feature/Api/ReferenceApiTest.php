<?php

namespace Tests\Feature\Api;

use App\Models\Category;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Support\MembuatLowongan;
use Tests\TestCase;

// Data pilihan yang dibutuhkan klien untuk mengisi lowongan.
class ReferenceApiTest extends TestCase
{
    use MembuatLowongan;
    use RefreshDatabase;

    public function test_daftar_kategori_urut_abjad(): void
    {
        Category::create(['name' => 'Kuliner', 'slug' => 'kuliner']);
        Category::create(['name' => 'Kebersihan', 'slug' => 'kebersihan']);

        $this->getJson('/api/v1/categories')->assertOk()->assertJsonPath('data.*.name', ['Kebersihan', 'Kuliner']);
    }

    public function test_wilayah_dibuka_bertingkat(): void
    {
        $provinsi = $this->buatWilayah();
        $kota = $this->buatWilayah('city', $provinsi->id);

        $this->getJson('/api/v1/regions')->assertOk()->assertJsonPath('data.*.id', [$provinsi->id]);
        $this->getJson("/api/v1/regions/{$provinsi->id}")->assertOk()->assertJsonPath('data.*.id', [$kota->id]);
        $this->getJson('/api/v1/regions/999999')->assertNotFound();
    }

    public function test_daftar_jenis_pekerjaan(): void
    {
        $this->getJson('/api/v1/job-types')
            ->assertOk()
            ->assertJsonCount(4, 'data')
            ->assertJsonPath('data.1', ['value' => 'paruh_waktu', 'label' => 'Paruh Waktu']);
    }
}
