<?php

namespace Tests\Feature;

use App\Enums\ApplicationStatus;
use App\Models\Application;
use App\Models\ContactAccessLog;
use App\Models\JobPosting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Support\MembuatLowongan;
use Tests\TestCase;

// Alur inti PRD 18.4: melamar, dilihat, diputuskan, lalu kontak dibuka.
class ApplicationFlowTest extends TestCase
{
    use MembuatLowongan;
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    private function pencari(string $wa = '6281200000001'): User
    {
        $user = User::factory()->seeker()->identityVerified()->create();
        $user->forceFill(['whatsapp_number' => $wa])->save();
        $user->seekerProfile()->create(['summary' => 'Teliti dan rajin']);

        return $user;
    }

    private function pemberi(): User
    {
        $user = User::factory()->employer()->identityVerified()->create();
        $user->forceFill(['whatsapp_number' => '6281200000099'])->save();

        return $user;
    }

    private function lamaran(JobPosting $job, User $pencari, ApplicationStatus $status = ApplicationStatus::Sent): Application
    {
        $lamaran = Application::create(['job_id' => $job->id, 'seeker_profile_id' => $pencari->seekerProfile->id]);
        $lamaran->status = $status;
        $lamaran->save();

        return $lamaran;
    }

    public function test_alur_lengkap_dari_tombol_lamar_sampai_kontak_terbuka(): void
    {
        $pemberi = $this->pemberi();
        $pencari = $this->pencari();
        $job = $this->buatLowongan(['user_id' => $pemberi->id]);

        $this->actingAs($pencari)->get(route('job-postings.public.show', $job))
            ->assertOk()
            ->assertSee(route('applications.store', $job))
            ->assertDontSee('Jalan Rahasia No. 7');

        $this->post(route('applications.store', $job))->assertRedirect(route('applications.index'));
        $lamaran = Application::sole();
        $this->assertSame(ApplicationStatus::Sent, $lamaran->fresh()->status);
        $this->assertDatabaseHas('notifications', ['user_id' => $pemberi->id, 'type' => 'new_application']);

        // Membuka daftar pelamar mengubah Terkirim menjadi Dilihat dan menampilkan profil pelamar.
        $this->actingAs($pemberi)->get(route('applicants.index', $job))
            ->assertOk()->assertSee('Teliti dan rajin')->assertSee('Dilihat');
        $this->assertSame(ApplicationStatus::Seen, $lamaran->fresh()->status);
        $this->assertDatabaseMissing('notifications', ['user_id' => $pencari->id]); // dilihat bukan kabar penting

        $this->patch(route('applicants.update', [$job, $lamaran]), ['status' => 'accepted'])->assertSessionHasNoErrors();
        $this->assertDatabaseHas('notifications', ['user_id' => $pencari->id, 'type' => 'application_accepted']);

        $this->get(route('applicants.index', $job))->assertSee(route('applications.contact.employer', [$job, $lamaran]));
        $this->get(route('applications.contact.employer', [$job, $lamaran]))
            ->assertOk()->assertSee('https://wa.me/6281200000001', false);

        $this->actingAs($pencari)->get(route('applications.contact.seeker', $lamaran))
            ->assertOk()
            ->assertSee('https://wa.me/6281200000099', false)
            ->assertSee('Jalan Rahasia No. 7')
            ->assertSee('Jangan pernah membayar biaya');

        $this->assertSame(2, ContactAccessLog::count());
    }

    public function test_lamaran_ganda_ditolak(): void
    {
        $job = $this->buatLowongan();
        $this->actingAs($this->pencari());

        $this->post(route('applications.store', $job));
        $this->post(route('applications.store', $job))->assertSessionHasErrors('application');

        $this->assertSame(1, Application::count());
    }

    public function test_lowongan_tersembunyi_atau_diturunkan_tidak_bisa_dilamar(): void
    {
        $this->actingAs($this->pencari());

        $this->post(route('applications.store', $this->buatLowongan(['is_hidden' => true])))->assertForbidden();
        $this->post(route('applications.store', $this->buatLowongan(['status' => 'unpublished'])))->assertForbidden();
        $this->assertSame(0, Application::count());
    }

    public function test_belum_terverifikasi_dan_pemberi_kerja_tidak_bisa_melamar(): void
    {
        $job = $this->buatLowongan();

        $this->actingAs(User::factory()->seeker()->create())
            ->post(route('applications.store', $job))->assertRedirect('/verifikasi');
        $this->actingAs($this->pemberi())
            ->post(route('applications.store', $job))->assertForbidden();
        $this->assertSame(0, Application::count());
    }

    public function test_tombol_di_detail_lowongan_mengikuti_pengunjung(): void
    {
        $job = $this->buatLowongan();
        $url = route('job-postings.public.show', $job);

        $this->get($url)->assertSee('Masuk untuk melamar');
        $this->actingAs(User::factory()->seeker()->create())->get($url)->assertSee('Selesaikan verifikasi akun');
        $this->actingAs($this->pemberi())->get($url)->assertSee('Hanya akun Pencari Kerja')->assertDontSee('Lamar pekerjaan ini');

        $pencari = $this->pencari();
        $this->lamaran($job, $pencari);
        $this->actingAs($pencari)->get($url)->assertSee('Lihat lamaran saya')->assertDontSee('Lamar pekerjaan ini');
    }

    public function test_kontak_tertutup_sebelum_diterima_untuk_orang_lain_dan_saat_dibatasi(): void
    {
        $job = $this->buatLowongan();
        $pencari = $this->pencari();
        $lamaran = $this->lamaran($job, $pencari, ApplicationStatus::Seen);
        $url = route('applications.contact.seeker', $lamaran);

        $this->actingAs($pencari)->get($url)->assertForbidden();

        $lamaran->status = ApplicationStatus::Accepted;
        $lamaran->save();
        $this->actingAs($this->pencari('6281200000002'))->get($url)->assertNotFound();

        $pencari->forceFill(['contact_restricted_at' => now()])->save();
        $this->actingAs($pencari->fresh())->get($url)->assertForbidden();

        $this->assertSame(0, ContactAccessLog::count());
    }

    public function test_menu_mengikuti_peran(): void
    {
        $this->actingAs($this->pencari())->get(route('profile.show'))
            ->assertSee(route('applications.index'))->assertSee(route('notifications.index'))
            ->assertDontSee(route('job-postings.index').'"', false);

        $this->actingAs($this->pemberi())->get(route('profile.show'))
            ->assertSee(route('job-postings.index'))->assertDontSee(route('applications.index').'"', false);
    }

    public function test_lowongan_yang_tanggal_kerjanya_lewat_tidak_tampil_dan_tidak_bisa_dilamar(): void
    {
        $lewat = $this->buatLowongan(['title' => 'Kerja Kemarin', 'work_date' => today()->subDay()->toDateString()]);
        $this->buatLowongan(['title' => 'Kerja Hari Ini', 'work_date' => today()->toDateString()]);

        $this->get(route('job-postings.public.index'))->assertSee('Kerja Hari Ini')->assertDontSee('Kerja Kemarin');
        $this->getJson(route('api.jobs.index'))->assertJsonCount(1, 'data');

        // Tautan lama tetap terbuka, tetapi tanpa tombol untuk melamar.
        $this->get(route('job-postings.public.show', $lewat))
            ->assertOk()->assertSee('Lowongan sudah lewat')->assertDontSee('Masuk untuk melamar');

        $this->actingAs($this->pencari())->get(route('job-postings.public.show', $lewat))
            ->assertSee('Lowongan sudah lewat')->assertDontSee(route('applications.store', $lewat));

        $this->post(route('applications.store', $lewat))->assertForbidden();
        $this->assertSame(0, Application::count());
    }

    public function test_lowongan_hari_ini_masih_bisa_dilamar(): void
    {
        $job = $this->buatLowongan(['work_date' => today()->toDateString()]);

        $this->actingAs($this->pencari())->post(route('applications.store', $job))->assertRedirect(route('applications.index'));
        $this->assertSame(1, Application::count());
    }

    public function test_terima_dan_tolak_pelamar_meminta_konfirmasi(): void
    {
        $job = $this->buatLowongan();
        $this->lamaran($job, $this->pencari());

        $this->actingAs($job->user)->get(route('applicants.index', $job))
            ->assertSee('return confirm(\'Terima pelamar ini?', false)
            ->assertSee('return confirm(\'Tolak pelamar ini?', false);
    }
}
