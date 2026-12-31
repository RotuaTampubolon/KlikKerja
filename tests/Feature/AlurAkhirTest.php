<?php

namespace Tests\Feature;

use App\Enums\ApplicationStatus;
use App\Enums\SanctionType;
use App\Models\Admin;
use App\Models\Application;
use App\Models\JobPosting;
use App\Models\Report;
use App\Models\User;
use App\Models\UserSanction;
use App\Models\Verification;
use App\Services\Verification\AdminVerificationService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\URL;
use Tests\Support\MembuatLowongan;
use Tests\TestCase;

// Jalan buntu yang ditemukan saat menelusuri alur dari awal sampai akhir.
class AlurAkhirTest extends TestCase
{
    use MembuatLowongan;
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    private function lamaranDiterima(User $pencari, JobPosting $job): Application
    {
        $lamaran = Application::create(['job_id' => $job->id, 'seeker_profile_id' => $pencari->seekerProfile()->create()->id]);
        $lamaran->status = ApplicationStatus::Accepted;
        $lamaran->save();

        return $lamaran;
    }

    private function blokir(User $user, string $alasan): void
    {
        $sanksi = new UserSanction(['type' => SanctionType::Ban, 'reason' => $alasan]);
        $sanksi->admin_id = $this->admin()->id;
        $user->sanctions()->save($sanksi);
    }

    private function admin(): Admin
    {
        return Admin::create(['name' => 'Admin Uji', 'email' => 'admin@example.test', 'password' => 'rahasia123']);
    }

    public function test_pekerja_yang_diterima_tetap_bisa_melaporkan_lowongan_yang_sudah_ditutup(): void
    {
        $pencari = User::factory()->seeker()->identityVerified()->create();
        $job = $this->buatLowongan(['status' => 'closed']);
        $lamaran = $this->lamaranDiterima($pencari, $job);
        $halaman = route('applications.show', $lamaran);

        $this->actingAs($pencari)->get(route('job-postings.public.show', $job))->assertNotFound();
        $this->get($halaman)
            ->assertSee('Laporkan lowongan')
            ->assertSee('action="'.route('reports.store').'"', false)
            ->assertSee('name="job_id" value="'.$job->id.'"', false);

        $kirim = fn () => $this->followingRedirects()->from($halaman)->post(route('reports.store'), ['job_id' => $job->id, 'reason' => 'money_request']);
        $kirim()->assertSee('Laporan berhasil dikirim.');
        $kirim()->assertSee('Anda sudah pernah melaporkan lowongan ini.');
        $this->assertSame(1, Report::count());
    }

    public function test_akun_diblokir_melihat_alasannya_saat_masuk(): void
    {
        $user = User::factory()->seeker()->create(['password' => 'rahasia123']);
        $this->blokir($user, 'Meminta uang kepada pelamar');

        $this->post(route('login.store'), ['email' => $user->email, 'password' => 'rahasia123'])
            ->assertSessionHasErrors(['email' => 'Akun Anda diblokir. Alasan: Meminta uang kepada pelamar.']);
        $this->assertGuest('web');
    }

    public function test_alasan_blokir_tidak_terlihat_tanpa_kata_sandi_yang_benar(): void
    {
        $user = User::factory()->seeker()->create(['password' => 'rahasia123']);
        $this->blokir($user, 'Meminta uang kepada pelamar');

        $this->post(route('login.store'), ['email' => $user->email, 'password' => 'salah12345'])
            ->assertSessionHasErrors(['email' => 'Email atau kata sandi salah.']);
    }

    public function test_akun_ditangguhkan_melihat_batas_waktu_dan_alasannya(): void
    {
        $sanksi = new UserSanction(['type' => SanctionType::Suspension, 'reason' => 'Data palsu.', 'expires_at' => '2027-01-05 10:00:00']);

        $this->assertSame('Akun Anda ditangguhkan sampai 05 Januari 2027, 10.00 WIB. Alasan: Data palsu.', $sanksi->blockedMessage());
    }

    public function test_tautan_verifikasi_email_yang_kedaluwarsa_diarahkan_ke_halaman_masuk(): void
    {
        $user = User::factory()->create(['email_verified_at' => null]);
        $tautan = URL::temporarySignedRoute('verification.verify', now()->subMinute(), ['id' => $user->id, 'hash' => sha1($user->email)]);

        $this->followingRedirects()->get($tautan)
            ->assertOk()
            ->assertSee('Tautan verifikasi sudah kedaluwarsa.');
        $this->assertNull($user->fresh()->email_verified_at);
    }

    public function test_halaman_ditolak_menyebut_sebabnya(): void
    {
        $pencari = User::factory()->seeker()->identityVerified()->create();
        $lamaran = $this->lamaranDiterima($pencari, $this->buatLowongan());
        $pencari->forceFill(['contact_restricted_at' => now()])->save();

        $this->actingAs($pencari)->get(route('applications.contact.seeker', $lamaran))
            ->assertForbidden()
            ->assertSee('Akses kontak Anda dibatasi oleh Admin.');

        // Pesan bawaan Laravel berbahasa Inggris tidak ikut tampil.
        $lain = User::factory()->seeker()->identityVerified()->create();
        $lain->seekerProfile()->create();
        $this->actingAs($lain)->get(route('applications.show', $lamaran))
            ->assertForbidden()
            ->assertSee('Anda tidak memiliki izin untuk membuka halaman ini.')
            ->assertDontSee('unauthorized');
    }

    public function test_cara_kerja_hanya_menjanjikan_laporan_lowongan(): void
    {
        $this->get(route('cara-kerja'))
            ->assertSee('Laporkan lowongan yang mencurigakan.')
            ->assertDontSee('atau profil yang mencurigakan');
    }

    public function test_alasan_penolakan_verifikasi_diakhiri_titik(): void
    {
        $admin = $this->admin();

        foreach (['Foto KTP buram', 'Foto KTP buram.'] as $alasan) {
            $user = User::factory()->seeker()->create();
            $pengajuan = new Verification(['phone_number' => '6281200000001', 'ktp_path' => 'ktp/a.jpg', 'selfie_path' => 'selfie/a.jpg']);
            $pengajuan->user_id = $user->id;
            $pengajuan->submitted_at = now();
            $pengajuan->save();

            app(AdminVerificationService::class)->tolak($admin, $pengajuan, $alasan);

            $this->assertSame(
                'Verifikasi identitas Anda ditolak. Alasan: Foto KTP buram. Silakan unggah ulang dokumen Anda.',
                $user->notifications()->sole()->message,
            );
        }
    }
}
