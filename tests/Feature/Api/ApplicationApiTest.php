<?php

namespace Tests\Feature\Api;

use App\Models\Application;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\Support\MembuatLowongan;
use Tests\TestCase;

class ApplicationApiTest extends TestCase
{
    use MembuatLowongan;
    use RefreshDatabase;

    private function pencari(): User
    {
        return Sanctum::actingAs(User::factory()->seeker()->identityVerified()->create());
    }

    public function test_melamar_201_dan_memberi_tahu_pemilik(): void
    {
        $job = $this->buatLowongan();
        $this->pencari();

        $this->postJson("/api/v1/jobs/{$job->slug}/applications")
            ->assertCreated()
            ->assertJsonPath('data.status', 'sent')
            ->assertJsonPath('data.job.slug', $job->slug);

        $this->assertDatabaseHas('notifications', ['user_id' => $job->user_id, 'type' => 'new_application']);
    }

    public function test_melamar_dua_kali_ditolak_409(): void
    {
        $job = $this->buatLowongan();
        $this->pencari();

        $this->postJson("/api/v1/jobs/{$job->slug}/applications")->assertCreated();
        $this->postJson("/api/v1/jobs/{$job->slug}/applications")->assertConflict();
        $this->assertSame(1, Application::count());
    }

    public function test_lowongan_yang_ditutup_tidak_bisa_dilamar(): void
    {
        $job = $this->buatLowongan(['status' => 'closed']);
        $this->pencari();

        $this->postJson("/api/v1/jobs/{$job->slug}/applications")->assertForbidden();
    }

    public function test_pemberi_kerja_tidak_bisa_melamar(): void
    {
        $job = $this->buatLowongan();
        Sanctum::actingAs(User::factory()->employer()->identityVerified()->create());

        $this->postJson("/api/v1/jobs/{$job->slug}/applications")
            ->assertForbidden()
            ->assertJsonPath('message', 'Peran akun Anda tidak berhak membuka bagian ini.');
    }

    public function test_pencari_hanya_melihat_lamarannya_sendiri(): void
    {
        $job = $this->buatLowongan();
        $lain = User::factory()->seeker()->create()->seekerProfile()->create();
        $punyaOrang = Application::create(['job_id' => $job->id, 'seeker_profile_id' => $lain->id]);

        $this->pencari();
        $this->getJson('/api/v1/applications')->assertOk()->assertJsonCount(0, 'data');

        $id = $this->postJson("/api/v1/jobs/{$job->slug}/applications")->json('data.id');
        $this->getJson('/api/v1/applications')->assertOk()->assertJsonCount(1, 'data')->assertJsonPath('data.0.id', $id);
        $this->getJson("/api/v1/applications/{$id}")->assertOk()->assertJsonPath('data.status', 'sent');
        $this->getJson("/api/v1/applications/{$punyaOrang->id}")->assertForbidden();
    }
}
