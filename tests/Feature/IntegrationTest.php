<?php

namespace Tests\Feature;

use App\Enums\AdminTaskStatus;
use App\Models\Admin;
use App\Models\AdminTask;
use App\Models\Application;
use App\Models\Content;
use App\Models\Notification;
use App\Models\Report;
use App\Models\User;
use App\Models\Verification;
use App\Services\Verification\AdminVerificationService;
use Illuminate\Support\Facades\Storage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Support\MembuatLowongan;
use Tests\TestCase;

// Sambungan antarmodul: laporan, moderasi, verifikasi, konten, dan kontak.
class IntegrationTest extends TestCase
{
    use MembuatLowongan;
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    private function admin(): Admin
    {
        return Admin::create(['name' => 'Admin Uji', 'email' => 'admin@example.test', 'password' => 'rahasia123']);
    }

    public function test_laporan_masuk_antrean_admin_dan_selesai_saat_ditutup(): void
    {
        $job = $this->buatLowongan();
        $this->actingAs(User::factory()->seeker()->create())
            ->post(route('reports.store'), ['job_id' => $job->id, 'reason' => 'fraud']);

        $tugas = AdminTask::where('ref_type', 'report')->sole();
        $this->assertSame(AdminTaskStatus::Open, $tugas->status);

        $this->actingAs($this->admin(), 'admin')
            ->post(route('admin.reports.close', Report::sole()), ['reason' => 'Tidak terbukti']);

        $this->assertSame(AdminTaskStatus::Done, $tugas->fresh()->status);
        $this->assertDatabaseHas('audit_logs', ['action' => 'report.closed']);
    }

    public function test_moderasi_tercatat_dan_memberi_tahu_pemilik(): void
    {
        $job = $this->buatLowongan();

        $this->actingAs($this->admin(), 'admin')
            ->post(route('admin.job-postings.hide', $job), ['reason' => 'Upah tidak jelas']);

        $this->assertTrue($job->fresh()->is_hidden);
        $this->assertDatabaseHas('audit_logs', ['action' => 'job_posting.hidden', 'subject_id' => $job->id]);
        $notifikasi = Notification::where('user_id', $job->user_id)->sole();
        $this->assertStringContainsString('Upah tidak jelas', $notifikasi->message);
        $this->assertSame(route('job-postings.index'), $notifikasi->url());
    }

    public function test_admin_bisa_mencari_dan_membuka_lowongan_tersembunyi(): void
    {
        $this->buatLowongan(['title' => 'Buruh Cuci']);
        $tersembunyi = $this->buatLowongan(['title' => 'Kuli Angkut', 'is_hidden' => true]);

        $this->actingAs($this->admin(), 'admin')
            ->get(route('admin.job-postings.index', ['tampilan' => 'tersembunyi']))
            ->assertOk()->assertSee('Kuli Angkut')->assertDontSee('Buruh Cuci');
        $this->get(route('admin.job-postings.index', ['q' => 'cuci']))->assertSee('Buruh Cuci')->assertDontSee('Kuli Angkut');
        $this->get(route('admin.job-postings.show', $tersembunyi))
            ->assertOk()->assertSee(route('admin.job-postings.restore', $tersembunyi));
    }

    public function test_hasil_verifikasi_masuk_notifikasi_web(): void
    {
        $user = User::factory()->seeker()->create();
        $v = new Verification(['phone_number' => '6281234567890', 'ktp_path' => 'ktp/a.jpg', 'selfie_path' => 'selfie/a.jpg']);
        $v->user_id = $user->id;
        $v->save();

        app(AdminVerificationService::class)->tolak($this->admin(), $v, 'Foto KTP buram sekali.');

        $notifikasi = Notification::where('user_id', $user->id)->sole();
        $this->assertStringContainsString('Foto KTP buram', $notifikasi->message);
        $this->assertSame(route('profile.show'), $notifikasi->url());
    }

    public function test_satuan_upah_terkunci_setelah_ada_pelamar(): void
    {
        $job = $this->buatLowongan();
        $profil = User::factory()->seeker()->create()->seekerProfile()->create();
        Application::create(['job_id' => $job->id, 'seeker_profile_id' => $profil->id]);

        $this->actingAs($job->user)->put(route('job-postings.update', $job), [
            ...$job->only(['title', 'category_id', 'region_id', 'description', 'worker_count', 'work_date', 'wage', 'location_detail']),
            'job_type' => $job->job_type->value,
            'start_time' => '08:00',
            'end_time' => '16:00',
            'wage_unit' => 'per_jam',
            'payment_method' => $job->payment_method->value,
            'payment_time' => $job->payment_time->value,
        ])->assertSessionHasErrors('wage_unit');

        $this->assertSame('per_hari', $job->fresh()->wage_unit->value);
    }

    public function test_filter_provinsi_menemukan_lowongan_di_kelurahan(): void
    {
        $provinsi = $this->buatWilayah();
        $kota = $this->buatWilayah('city', $provinsi->id);
        $kelurahan = $this->buatWilayah('village', $this->buatWilayah('district', $kota->id)->id);
        $this->buatLowongan(['title' => 'Di dalam', 'region_id' => $kelurahan->id]);
        $this->buatLowongan(['title' => 'Di luar']);

        $this->get(route('job-postings.public.index', ['region' => $provinsi->id]))
            ->assertSee('Di dalam')->assertDontSee('Di luar');
    }

    public function test_faq_yang_diterbitkan_tampil_di_bantuan(): void
    {
        Content::create(['type' => 'faq', 'title' => 'Apakah gratis?', 'body' => 'Ya.', 'is_published' => true, 'sort_order' => 0]);
        Content::create(['type' => 'faq', 'title' => 'Masih draf', 'body' => '-', 'is_published' => false, 'sort_order' => 0]);

        $this->get(route('help.index'))->assertOk()->assertSee('Apakah gratis?')->assertDontSee('Masih draf');
    }

    public function test_admin_membatasi_lalu_memulihkan_akses_kontak(): void
    {
        $user = User::factory()->seeker()->create();
        $url = route('admin.users.contact-restriction', $user);

        $this->actingAs($this->admin(), 'admin')->get(route('admin.users.show', $user))->assertSee($url);
        $this->post($url, ['reason' => 'Laporan serius']);
        $this->assertNotNull($user->fresh()->contact_restricted_at);
        $this->post($url, ['reason' => 'Sudah jelas']);
        $this->assertNull($user->fresh()->contact_restricted_at);

        $this->assertDatabaseHas('audit_logs', ['action' => 'user.contact_restricted']);
        $this->assertDatabaseHas('audit_logs', ['action' => 'user.contact_restored']);
    }

    public function test_akun_diblokir_tidak_bisa_membuka_notifikasi(): void
    {
        $user = User::factory()->seeker()->create();
        $this->actingAs($this->admin(), 'admin')->post(route('admin.users.ban', $user), ['reason' => 'Penipuan']);

        $this->actingAs($user, 'web')->get(route('notifications.index'))->assertRedirect(route('login'));
    }

    public function test_menghapus_akun_ikut_menghapus_foto_identitas(): void
    {
        Storage::fake('private');
        Storage::disk('private')->put('ktp/a.jpg', 'x');
        Storage::disk('private')->put('selfie/a.jpg', 'x');
        $user = User::factory()->seeker()->create();
        $v = new Verification(['phone_number' => '6281234567890', 'ktp_path' => 'ktp/a.jpg', 'selfie_path' => 'selfie/a.jpg']);
        $v->user_id = $user->id;
        $v->save();

        $user->delete();

        Storage::disk('private')->assertMissing(['ktp/a.jpg', 'selfie/a.jpg']);
    }

    public function test_admin_melihat_pekerjaan_yang_menunggu_lalu_hilang_setelah_ditangani(): void
    {
        $admin = $this->admin();
        $job = $this->buatLowongan(['title' => 'Buruh Cuci']);
        $this->actingAs(User::factory()->seeker()->create());
        $this->post(route('reports.store'), ['job_id' => $job->id, 'reason' => 'child_labor']);
        $this->post(route('support-tickets.store'), ['subject' => 'Tidak bisa masuk', 'message' => 'Tolong bantu saya.']);
        $laporan = Report::sole();

        $this->actingAs($admin, 'admin')->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('2 pekerjaan perlu ditangani')
            ->assertSee(route('admin.reports.show', $laporan))
            ->assertSee('Buruh Cuci')
            ->assertSee('Prioritas tinggi')
            ->assertSee('Tiket: Tidak bisa masuk');

        $this->post(route('admin.reports.close', $laporan), ['reason' => 'Sudah diperiksa']);

        $this->get(route('admin.dashboard'))
            ->assertSee('1 pekerjaan perlu ditangani')
            ->assertDontSee('Prioritas tinggi');
    }
}
