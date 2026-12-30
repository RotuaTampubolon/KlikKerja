<?php

namespace Tests\Feature;

use App\Enums\ApplicationStatus;
use App\Models\Application;
use App\Models\JobPosting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Testing\TestResponse;
use Tests\Support\MembuatLowongan;
use Tests\TestCase;

// Lowongan ditutup otomatis begitu jumlah pelamar yang diterima mencapai kebutuhan.
class ApplicantManagementTest extends TestCase
{
    use MembuatLowongan;
    use RefreshDatabase;

    private User $pemberi;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        $this->pemberi = User::factory()->employer()->identityVerified()->create();
        $this->actingAs($this->pemberi);
    }

    private function lowongan(int $butuh): JobPosting
    {
        return $this->buatLowongan(['user_id' => $this->pemberi->id, 'worker_count' => $butuh]);
    }

    private function pelamar(JobPosting $job): Application
    {
        $profil = User::factory()->seeker()->identityVerified()->create()->seekerProfile()->create();

        return Application::create(['job_id' => $job->id, 'seeker_profile_id' => $profil->id]);
    }

    private function putuskan(Application $lamaran, string $status): TestResponse
    {
        return $this->patch(route('applicants.update', [$lamaran->job_id, $lamaran]), ['status' => $status]);
    }

    public function test_lowongan_ditutup_saat_jumlah_diterima_sudah_cukup(): void
    {
        $job = $this->lowongan(2);
        [$a, $b] = [$this->pelamar($job), $this->pelamar($job)];

        $this->putuskan($a, 'accepted')->assertSessionHas('status', 'Status lamaran diperbarui.');
        $this->assertSame('active', $job->fresh()->getRawOriginal('status'));

        $this->putuskan($b, 'accepted')
            ->assertSessionHas('status', 'Status lamaran diperbarui. Lowongan ditutup karena jumlah pekerja sudah terpenuhi.');
        $this->assertSame('closed', $job->fresh()->getRawOriginal('status'));

        // Tidak tampil lagi di daftar lowongan dan tidak bisa dilamar.
        $this->get(route('job-postings.public.index'))->assertDontSee(route('job-postings.public.show', $job));
        $this->actingAs(User::factory()->seeker()->identityVerified()->create())->post(route('applications.store', $job));
        $this->assertDatabaseCount('applications', 2);
    }

    public function test_menolak_pelamar_tidak_menutup_lowongan(): void
    {
        $job = $this->lowongan(1);

        $this->putuskan($this->pelamar($job), 'rejected');

        $this->assertSame('active', $job->fresh()->getRawOriginal('status'));
    }

    public function test_pengganti_bisa_diterima_setelah_lowongan_ditutup_kalau_jumlah_pekerja_dinaikkan(): void
    {
        $job = $this->lowongan(1);
        [$pertama, $pengganti] = [$this->pelamar($job), $this->pelamar($job)];
        $this->putuskan($pertama, 'accepted');

        // Untuk mencari pengganti kalau pekerja pertama batal.
        $job->refresh()->update(['worker_count' => 2]);
        $this->putuskan($pengganti, 'accepted')->assertSessionHasNoErrors()->assertSessionHas('status', 'Status lamaran diperbarui.');

        $this->assertSame(ApplicationStatus::Accepted, $pengganti->fresh()->status);
    }
}
