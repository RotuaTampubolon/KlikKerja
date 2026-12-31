<?php

namespace Tests\Feature\Api;

use App\Models\Application;
use App\Models\Category;
use App\Models\JobPosting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\Support\MembuatLowongan;
use Tests\TestCase;

class JobPostingApiTest extends TestCase
{
    use MembuatLowongan;
    use RefreshDatabase;

    private function pemberi(): User
    {
        return Sanctum::actingAs(User::factory()->employer()->identityVerified()->create());
    }

    private function isian(array $isi = []): array
    {
        return [
            'title' => 'Tukang Cat',
            'category_id' => Category::create(['name' => 'Konstruksi', 'slug' => 'k-'.uniqid()])->id,
            'region_id' => $this->buatWilayah()->id,
            'description' => 'Mengecat dinding.',
            'worker_count' => 2,
            'job_type' => 'harian',
            'work_date' => now()->addDay()->toDateString(),
            'start_time' => '08:00',
            'end_time' => '16:00',
            'wage' => 150000,
            'wage_unit' => 'per_hari',
            'payment_method' => 'tunai',
            'payment_time' => 'setelah_pekerjaan',
            'location_detail' => 'Jalan Mawar 1',
            ...$isi,
        ];
    }

    private function lamar(JobPosting $job): void
    {
        $profil = User::factory()->seeker()->create()->seekerProfile()->create();
        Application::create(['job_id' => $job->id, 'seeker_profile_id' => $profil->id]);
    }

    public function test_daftar_publik_hanya_berisi_lowongan_yang_boleh_tampil(): void
    {
        $tampil = $this->buatLowongan();
        $this->buatLowongan(['is_hidden' => true]);
        $this->buatLowongan(['status' => 'closed']);

        $this->getJson('/api/v1/jobs')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.slug', $tampil->slug)
            ->assertJsonPath('meta.total', 1);
    }

    public function test_daftar_bisa_dicari_dan_disaring(): void
    {
        $kebun = $this->buatLowongan();
        $this->buatLowongan(['title' => 'Kurir Paket', 'description' => 'Antar.', 'job_type' => 'kontrak']);

        foreach (['q=Kebun', 'category='.$kebun->category_id, 'region='.$kebun->region_id, 'job_type=harian'] as $saringan) {
            $this->getJson('/api/v1/jobs?'.$saringan)
                ->assertOk()
                ->assertJsonCount(1, 'data')
                ->assertJsonPath('data.0.slug', $kebun->slug);
        }
    }

    public function test_saringan_yang_salah_ditolak_422(): void
    {
        $this->getJson('/api/v1/jobs?job_type=ngawur')->assertUnprocessable()->assertJsonValidationErrors('job_type');
    }

    public function test_detail_publik_tidak_membocorkan_alamat_lengkap(): void
    {
        $job = $this->buatLowongan();

        $this->getJson("/api/v1/jobs/{$job->slug}")
            ->assertOk()
            ->assertJsonPath('data.title', 'Tukang Kebun')
            ->assertDontSee('Jalan Rahasia');
    }

    public function test_lowongan_tersembunyi_404(): void
    {
        $job = $this->buatLowongan(['is_hidden' => true]);

        $this->getJson("/api/v1/jobs/{$job->slug}")->assertNotFound();
    }

    public function test_pemberi_kerja_membuat_lowongan_201(): void
    {
        $pemberi = $this->pemberi();

        $respons = $this->postJson('/api/v1/my/jobs', $this->isian())
            ->assertCreated()
            ->assertJsonPath('data.title', 'Tukang Cat')
            ->assertJsonPath('data.location_detail', 'Jalan Mawar 1');

        $respons->assertHeader('Location', route('api.jobs.show', JobPosting::sole()));
        $this->assertDatabaseHas('job_postings', ['title' => 'Tukang Cat', 'user_id' => $pemberi->id, 'status' => 'active']);
    }

    public function test_isian_tidak_lengkap_ditolak_422(): void
    {
        $this->pemberi();

        $this->postJson('/api/v1/my/jobs', $this->isian(['title' => '', 'wage' => 0]))
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['title', 'wage']);
    }

    public function test_hanya_pemberi_kerja_terverifikasi_yang_boleh_membuat(): void
    {
        $isian = $this->isian();
        $this->postJson('/api/v1/my/jobs', $isian)->assertUnauthorized();

        Sanctum::actingAs(User::factory()->seeker()->identityVerified()->create());
        $this->postJson('/api/v1/my/jobs', $isian)->assertForbidden();

        Sanctum::actingAs(User::factory()->employer()->create());
        $this->postJson('/api/v1/my/jobs', $isian)->assertForbidden();

        $this->assertSame(0, JobPosting::count());
    }

    public function test_daftar_milik_sendiri_tidak_memuat_milik_orang_lain(): void
    {
        $this->buatLowongan();
        $milik = $this->buatLowongan(['user_id' => $this->pemberi()->id, 'is_hidden' => true]);

        $this->getJson('/api/v1/my/jobs')->assertOk()->assertJsonCount(1, 'data')->assertJsonPath('data.0.id', $milik->id);
    }

    public function test_pemilik_mengubah_lowongan(): void
    {
        $job = $this->buatLowongan(['user_id' => $this->pemberi()->id]);

        $this->putJson("/api/v1/my/jobs/{$job->id}", $this->isian(['title' => 'Judul Baru']))
            ->assertOk()
            ->assertJsonPath('data.title', 'Judul Baru');
    }

    public function test_upah_tidak_bisa_diubah_setelah_ada_pelamar(): void
    {
        $job = $this->buatLowongan(['user_id' => $this->pemberi()->id]);
        $this->lamar($job);

        $this->putJson("/api/v1/my/jobs/{$job->id}", $this->isian(['category_id' => $job->category_id, 'wage' => 1]))
            ->assertUnprocessable()
            ->assertJsonValidationErrors('wage');
        $this->assertSame('100000.00', $job->fresh()->wage);
    }

    public function test_lowongan_orang_lain_tidak_bisa_diubah_atau_dihapus(): void
    {
        $job = $this->buatLowongan();
        $this->pemberi();

        $this->putJson("/api/v1/my/jobs/{$job->id}", $this->isian())->assertForbidden();
        $this->deleteJson("/api/v1/my/jobs/{$job->id}")->assertForbidden();
        $this->assertModelExists($job);
    }

    public function test_lowongan_tanpa_pelamar_bisa_dihapus_204(): void
    {
        $job = $this->buatLowongan(['user_id' => $this->pemberi()->id]);

        $this->deleteJson("/api/v1/my/jobs/{$job->id}")->assertNoContent();
        $this->assertModelMissing($job);
    }

    public function test_lowongan_yang_punya_pelamar_tidak_bisa_dihapus_409(): void
    {
        $job = $this->buatLowongan(['user_id' => $this->pemberi()->id]);
        $this->lamar($job);

        $this->deleteJson("/api/v1/my/jobs/{$job->id}")->assertConflict();
        $this->assertModelExists($job);
    }

    // Laporan dan riwayat moderasi adalah bukti Admin; pemilik tidak boleh menghilangkannya.
    public function test_lowongan_yang_dilaporkan_tidak_bisa_dihapus_409(): void
    {
        $job = $this->buatLowongan(['user_id' => $this->pemberi()->id]);
        $job->reports()->create(['user_id' => User::factory()->create()->id, 'reason' => 'fraud']);

        $this->deleteJson("/api/v1/my/jobs/{$job->id}")->assertConflict();
        $this->assertModelExists($job);
    }

    public function test_alamat_yang_tidak_ada_dijawab_json_404(): void
    {
        $this->get('/api/v1/tidak-ada')->assertNotFound()->assertHeader('content-type', 'application/json');
    }

    public function test_patch_hanya_mengubah_kolom_yang_dikirim(): void
    {
        $job = $this->buatLowongan(['user_id' => $this->pemberi()->id, 'requirements' => 'Bawa sepatu']);

        $this->patchJson("/api/v1/my/jobs/{$job->id}", ['title' => 'Judul Baru'])
            ->assertOk()
            ->assertJsonPath('data.title', 'Judul Baru')
            ->assertJsonPath('data.requirements', 'Bawa sepatu')
            ->assertJsonPath('data.start_time', '08:00')
            ->assertJsonPath('data.wage', 100000);

        // null yang dikirim sengaja berarti "kosongkan", bukan "tidak dikirim".
        $this->patchJson("/api/v1/my/jobs/{$job->id}", ['requirements' => null])
            ->assertOk()
            ->assertJsonPath('data.requirements', null);
    }

    public function test_put_tetap_menuntut_isian_lengkap(): void
    {
        $job = $this->buatLowongan(['user_id' => $this->pemberi()->id]);

        $this->putJson("/api/v1/my/jobs/{$job->id}", ['title' => 'Judul Baru'])
            ->assertUnprocessable()->assertJsonValidationErrors('description');
    }

    public function test_patch_memakai_aturan_yang_sama_dengan_put(): void
    {
        $job = $this->buatLowongan(['user_id' => $this->pemberi()->id]);

        // Jam selesai diperiksa terhadap jam mulai yang tersimpan (08:00).
        $this->patchJson("/api/v1/my/jobs/{$job->id}", ['end_time' => '08:00'])
            ->assertUnprocessable()->assertJsonValidationErrors('end_time');
        $this->patchJson("/api/v1/my/jobs/{$job->id}", ['title' => ''])
            ->assertUnprocessable()->assertJsonValidationErrors('title');

        $this->lamar($job);
        $this->patchJson("/api/v1/my/jobs/{$job->id}", ['wage' => 1])
            ->assertUnprocessable()->assertJsonValidationErrors('wage');
        $this->patchJson("/api/v1/my/jobs/{$job->id}", ['title' => 'Boleh Diganti'])->assertOk();
    }

    public function test_pemilik_menutup_lowongan_sekali_saja(): void
    {
        $job = $this->buatLowongan(['user_id' => $this->pemberi()->id]);

        $this->postJson("/api/v1/my/jobs/{$job->id}/close")->assertOk()->assertJsonPath('data.status', 'closed');
        $this->getJson("/api/v1/jobs/{$job->slug}")->assertNotFound();
        $this->postJson("/api/v1/my/jobs/{$job->id}/close")->assertConflict();
    }

    public function test_lowongan_orang_lain_tidak_bisa_dipatch_atau_ditutup(): void
    {
        $job = $this->buatLowongan();

        $this->postJson("/api/v1/my/jobs/{$job->id}/close")->assertUnauthorized();
        $this->pemberi();
        $this->patchJson("/api/v1/my/jobs/{$job->id}", ['title' => 'Dibajak'])->assertForbidden();
        $this->postJson("/api/v1/my/jobs/{$job->id}/close")->assertForbidden();

        $this->assertSame(['Tukang Kebun', 'active'], [$job->fresh()->title, $job->fresh()->status->value]);
    }
}
