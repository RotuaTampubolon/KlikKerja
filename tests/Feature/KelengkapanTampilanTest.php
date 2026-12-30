<?php

namespace Tests\Feature;

use App\Enums\ApplicationStatus;
use App\Enums\ContentType;
use App\Enums\ReportPriority;
use App\Enums\ReportReason;
use App\Enums\ReportStatus;
use App\Models\Admin;
use App\Models\Application;
use App\Models\Notification;
use App\Models\Region;
use App\Models\Report;
use App\Models\SupportTicket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\Support\MembuatLowongan;
use Tests\TestCase;

// Data yang sudah tersimpan harus terlihat oleh orang yang membutuhkannya.
class KelengkapanTampilanTest extends TestCase
{
    use MembuatLowongan;
    use RefreshDatabase;

    private Region $kota;

    private Region $kecamatan;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();

        $provinsi = Region::create(['name' => 'Sumatera Utara', 'slug' => 'sumatera-utara', 'type' => 'province']);
        $this->kota = Region::create(['name' => 'Medan', 'slug' => 'medan', 'type' => 'city', 'parent_id' => $provinsi->id]);
        $this->kecamatan = Region::create(['name' => 'Medan Baru', 'slug' => 'medan-baru', 'type' => 'district', 'parent_id' => $this->kota->id]);
    }

    private function admin(): Admin
    {
        return Admin::create(['name' => 'Admin Uji', 'email' => 'admin@example.test', 'password' => 'rahasia123']);
    }

    private function pencari(): User
    {
        $user = User::factory()->seeker()->identityVerified()->create();
        $user->forceFill(['whatsapp_number' => '6281200000001'])->save();
        $user->seekerProfile()->create(['summary' => 'Teliti dan rajin']);

        return $user;
    }

    private function pemberi(array $profil = []): User
    {
        $user = User::factory()->employer()->identityVerified()->create();
        $user->employerProfile()->create([
            'account_type' => 'business',
            'display_name' => 'Toko Sari',
            'region_id' => $this->kecamatan->id,
            'additional_info' => 'Toko buah sejak 2010.',
            ...$profil,
        ]);

        return $user;
    }

    public function test_nama_wilayah_lengkap_sampai_provinsi(): void
    {
        $this->assertSame('Sumatera Utara', $this->kota->parent->label());
        $this->assertSame('Medan, Sumatera Utara', $this->kota->label());
        $this->assertSame('Medan Baru, Medan, Sumatera Utara', $this->kecamatan->label());
        $this->assertSame('Medan, Sumatera Utara', $this->kecamatan->labelKota());
        $this->assertSame('Sumatera Utara', $this->kota->parent->labelKota());
    }

    public function test_daftar_lowongan_menampilkan_provinsi_tanpa_query_per_baris(): void
    {
        $this->buatLowongan(['region_id' => $this->kecamatan->id]);
        $url = route('job-postings.public.index');
        $this->get($url)->assertSee('Medan Baru, Medan, Sumatera Utara');

        $hitung = function () use ($url): int {
            DB::flushQueryLog();
            DB::enableQueryLog();
            $this->get($url)->assertOk();

            return count(DB::getQueryLog());
        };

        $satu = $hitung();
        foreach (range(1, 4) as $ignored) {
            $this->buatLowongan(['region_id' => $this->kecamatan->id]);
        }
        $this->assertSame($satu, $hitung());
    }

    public function test_pelamar_tetap_bisa_membaca_isi_pekerjaan_setelah_lowongan_tutup(): void
    {
        $pencari = $this->pencari();
        $job = $this->buatLowongan([
            'region_id' => $this->kota->id, 'description' => 'Memangkas rumput.', 'requirements' => 'Membawa sepatu bot.', 'worker_count' => 7,
        ]);
        $lamaran = Application::create(['job_id' => $job->id, 'seeker_profile_id' => $pencari->seekerProfile->id]);
        $lamaran->forceFill(['status' => ApplicationStatus::Accepted])->save();
        $job->update(['status' => 'closed']);

        $this->actingAs($pencari)->get(route('job-postings.public.show', $job))->assertNotFound();
        $this->get(route('applications.show', $lamaran))
            ->assertOk()
            ->assertSee('Memangkas rumput.')
            ->assertSee('Membawa sepatu bot.')
            ->assertSee('7 orang')
            ->assertSee($job->payment_method->label())
            ->assertSee('Medan, Sumatera Utara')
            ->assertDontSee('Jalan Rahasia No. 7'); // alamat ada di halaman kontak
    }

    public function test_profil_pemberi_kerja_tampil_di_lowongan_tanpa_kecamatan(): void
    {
        $job = $this->buatLowongan(['user_id' => $this->pemberi()->id, 'region_id' => $this->kota->id]);

        $this->get(route('job-postings.public.show', $job))
            ->assertOk()
            ->assertSee('Toko Sari')
            ->assertSee('Usaha')
            ->assertSee('Toko buah sejak 2010.')
            ->assertSee('Medan, Sumatera Utara')
            ->assertDontSee('Medan Baru');
    }

    public function test_lowongan_pemberi_tanpa_profil_tetap_terbuka(): void
    {
        $this->get(route('job-postings.public.show', $this->buatLowongan()))->assertOk();
    }

    public function test_lowongan_yang_tanggalnya_lewat_tidak_disebut_aktif(): void
    {
        $pemberi = $this->pemberi();
        $job = $this->buatLowongan(['user_id' => $pemberi->id, 'work_date' => now()->subDay()->toDateString()]);

        $this->actingAs($pemberi)->get(route('job-postings.index'))->assertSee('Sudah lewat');

        $job->update(['work_date' => now()->toDateString()]);
        $this->get(route('job-postings.index'))->assertDontSee('Sudah lewat')->assertSee('Aktif');
    }

    public function test_edit_lowongan_memakai_pilihan_wilayah_bertingkat(): void
    {
        $pemberi = $this->pemberi();
        $job = $this->buatLowongan(['user_id' => $pemberi->id, 'region_id' => $this->kecamatan->id]);

        $this->actingAs($pemberi)->get(route('job-postings.edit', $job))
            ->assertSee('id="district"', false)
            ->assertSee('name="region_id" value="'.$this->kecamatan->id.'"', false)
            ->assertSee('data-jalur="['.$this->kota->parent_id.','.$this->kota->id.','.$this->kecamatan->id.']"', false);
    }

    public function test_admin_melihat_rincian_lowongan(): void
    {
        $job = $this->buatLowongan(['region_id' => $this->kota->id, 'worker_count' => 7]);

        $this->actingAs($this->admin(), 'admin')->get(route('admin.job-postings.show', $job))
            ->assertOk()
            ->assertSee('Rp100.000')
            ->assertSee(mb_strtolower($job->payment_time->label()))
            ->assertSee('08.00-16.00')
            ->assertSee($job->workDateLabel())
            ->assertSee('7 orang')
            ->assertSee($job->job_type->label())
            ->assertSee('Jalan Rahasia No. 7')
            ->assertSee('Medan, Sumatera Utara');
    }

    public function test_admin_melihat_data_dan_profil_pengguna(): void
    {
        $pencari = $this->pencari();
        $pencari->seekerProfile->workExperiences()->create(['title' => 'Juru masak', 'workplace' => 'Warung Uji', 'started_at' => '2020-01-01']);
        $pemberi = $this->pemberi();
        $tanpaProfil = User::factory()->create(['role' => null]);

        $this->actingAs($this->admin(), 'admin')->get(route('admin.users.show', $pencari))
            ->assertOk()
            ->assertSee('+6281200000001')
            ->assertSee('Bergabung')
            ->assertSee('Teliti dan rajin')
            ->assertSee('Juru masak')
            ->assertSee('Warung Uji');

        $this->get(route('admin.users.show', $pemberi))
            ->assertOk()
            ->assertSee('Toko Sari')
            ->assertSee('Usaha')
            ->assertSee('Toko buah sejak 2010.')
            ->assertSee('Medan Baru, Medan, Sumatera Utara');

        $this->get(route('admin.users.show', $tanpaProfil))->assertOk();
    }

    public function test_tiket_bisa_dibalas_dan_pengirim_diberi_tahu_saat_status_berubah(): void
    {
        $pengirim = $this->pencari();
        $tiket = SupportTicket::create(['user_id' => $pengirim->id, 'subject' => 'Tidak bisa melamar', 'message' => 'Tolong.'])->fresh();
        $this->actingAs($this->admin(), 'admin');

        $this->get(route('admin.tickets.show', $tiket))
            ->assertSee($pengirim->email)
            ->assertSee('mailto:'.$pengirim->email.'?subject='.rawurlencode('Re: Tidak bisa melamar'), false);

        // Hanya menugaskan, status tetap: tidak ada yang perlu dikabarkan.
        $this->patch(route('admin.tickets.update', $tiket), ['status' => 'open', 'assigned_to' => Admin::first()->id]);
        $this->assertDatabaseCount('notifications', 0);

        $this->patch(route('admin.tickets.update', $tiket), ['status' => 'resolved'])->assertSessionHasNoErrors();
        $kabar = Notification::sole();
        $this->assertSame($pengirim->id, (int) $kabar->user_id);
        $this->assertStringContainsString('Tidak bisa melamar', $kabar->message);
        $this->assertStringContainsString('Selesai', $kabar->message);

        $this->actingAs($pengirim)->get(route('notifications.index'))
            ->assertSee($kabar->message)
            ->assertSee(route('support-tickets.show', $tiket));
    }

    public function test_jenis_konten_dan_tanggal_laporan_berbahasa_indonesia(): void
    {
        $this->assertSame(['Banner', 'FAQ', 'Halaman bantuan'], array_map(fn ($jenis) => $jenis->label(), ContentType::cases()));

        $job = $this->buatLowongan(['region_id' => $this->kota->id]);
        $laporan = Report::create([
            'user_id' => $this->pencari()->id, 'reportable_type' => $job::class, 'reportable_id' => $job->id,
            'reason' => ReportReason::cases()[0], 'status' => ReportStatus::cases()[0], 'priority' => ReportPriority::cases()[0],
        ]);
        $this->actingAs($this->admin(), 'admin');

        foreach (['index', 'create'] as $halaman) {
            $this->get(route("admin.contents.{$halaman}"))->assertSee('Halaman bantuan')->assertDontSee('HelpPage');
        }

        $this->get(route('admin.reports.show', $laporan))
            ->assertOk()
            ->assertSee($job->workDateLabel())
            ->assertDontSee($job->work_date)
            ->assertSee('Medan, Sumatera Utara');
    }

    public function test_filter_pencarian_di_hp_terbuka_hanya_saat_ada_filter_terpilih(): void
    {
        $this->get(route('job-postings.public.index', ['q' => 'kebun']))
            ->assertOk()->assertSee('data-filter', false)->assertDontSee('data-filter open', false);

        $this->get(route('job-postings.public.index', ['job_type' => 'harian']))
            ->assertOk()->assertSee('data-filter open', false)->assertSee('Filter (1)');
    }
}
