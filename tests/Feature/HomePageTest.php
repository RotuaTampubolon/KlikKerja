<?php

namespace Tests\Feature;

use App\Enums\ApplicationStatus;
use App\Models\Application;
use App\Models\Content;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Support\MembuatLowongan;
use Tests\TestCase;

// Beranda pengguna yang sudah masuk, dan halaman yang menampilkan kartu lowongan.
class HomePageTest extends TestCase
{
    use MembuatLowongan;
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_pencari_kerja_langsung_melihat_lowongan_yang_tampil(): void
    {
        $tampil = $this->buatLowongan(['title' => 'Kasir Warung']);
        $this->buatLowongan(['title' => 'Sudah Disembunyikan', 'is_hidden' => true]);
        $this->buatLowongan(['title' => 'Sudah Ditutup', 'status' => 'closed']);

        $this->actingAs(User::factory()->seeker()->identityVerified()->create())->get('/')
            ->assertOk()
            ->assertSee('Lowongan terbaru')
            ->assertSee(route('job-postings.public.show', $tampil))
            ->assertSee('Rp100.000')
            ->assertDontSee('Sudah Disembunyikan')
            ->assertDontSee('Sudah Ditutup')
            ->assertDontSee('Jalan Rahasia No. 7');
    }

    public function test_tamu_melihat_lowongan_terbaru_yang_tampil_di_beranda(): void
    {
        $tampil = $this->buatLowongan(['title' => 'Kasir Warung']);
        $this->buatLowongan(['title' => 'Sudah Disembunyikan', 'is_hidden' => true]);
        $this->buatLowongan(['title' => 'Sudah Ditutup', 'status' => 'closed']);

        $this->get('/')
            ->assertOk()
            ->assertSee('Lowongan terbaru')
            ->assertSee(route('job-postings.public.show', $tampil))
            ->assertDontSee('Sudah Disembunyikan')
            ->assertDontSee('Sudah Ditutup')
            ->assertDontSee('Jalan Rahasia No. 7');
    }

    public function test_lowongan_yang_sudah_dilamar_ditandai(): void
    {
        $user = User::factory()->seeker()->identityVerified()->create();
        $job = $this->buatLowongan();
        $this->actingAs($user);

        $this->get('/')->assertDontSee('Dilamar');

        Application::create(['job_id' => $job->id, 'seeker_profile_id' => $user->seekerProfile()->create()->id]);
        $user->refresh();

        $this->get('/')->assertSee('Dilamar');
        $this->get(route('job-postings.public.index'))->assertSee('Dilamar');
    }

    public function test_pemberi_kerja_melihat_lowongannya_dan_bisa_membuka_pelamar(): void
    {
        $pemberi = User::factory()->employer()->identityVerified()->create();
        $job = $this->buatLowongan(['user_id' => $pemberi->id]);
        $milikOrang = $this->buatLowongan();

        foreach ([ApplicationStatus::Sent, ApplicationStatus::Seen] as $status) {
            $lamaran = Application::create([
                'job_id' => $job->id,
                'seeker_profile_id' => User::factory()->seeker()->create()->seekerProfile()->create()->id,
            ]);
            $lamaran->status = $status;
            $lamaran->save();
        }

        $this->actingAs($pemberi)->get('/')
            ->assertSee('Lowongan Anda')
            ->assertSee(route('applicants.index', $job))
            ->assertDontSee(route('applicants.index', $milikOrang))
            ->assertSee('1 baru');

        $this->get(route('job-postings.index'))
            ->assertSee(route('applicants.index', $job))
            ->assertSee('2 pelamar');
    }

    public function test_lowongan_dengan_pelamar_baru_tampil_paling_atas_di_beranda_pemberi_kerja(): void
    {
        $pemberi = User::factory()->employer()->identityVerified()->create();
        $lama = $this->buatLowongan(['user_id' => $pemberi->id, 'title' => 'Lowongan Lama']);
        $this->travel(1)->hours();
        foreach (range(1, 6) as $nomor) {
            $this->buatLowongan(['user_id' => $pemberi->id, 'title' => "Lowongan Baru {$nomor}"]);
        }

        Application::create([
            'job_id' => $lama->id,
            'seeker_profile_id' => User::factory()->seeker()->create()->seekerProfile()->create()->id,
        ]);

        // Tanpa pelamar baru, lowongan lama tidak masuk enam lowongan yang ditampilkan.
        $judul = $this->actingAs($pemberi)->get('/')->viewData('myJobs')->pluck('title');

        $this->assertCount(6, $judul);
        $this->assertSame(['Lowongan Lama', 'Lowongan Baru 6', 'Lowongan Baru 5'], $judul->take(3)->all());
    }

    public function test_banner_yang_diterbitkan_tampil_di_beranda(): void
    {
        Content::create(['type' => 'banner', 'title' => 'Libur layanan', 'body' => 'Tutup hari Minggu.', 'is_published' => true, 'sort_order' => 0]);
        Content::create(['type' => 'banner', 'title' => 'Masih draf', 'body' => '-', 'is_published' => false, 'sort_order' => 0]);

        $this->get('/')->assertSee('Libur layanan')->assertDontSee('Masih draf');
        $this->actingAs(User::factory()->seeker()->create())->get('/')->assertSee('Libur layanan');
    }

    public function test_kembali_dari_pratinjau_tidak_menghapus_isian(): void
    {
        $job = $this->buatLowongan();
        $this->actingAs($job->user)->post(route('job-postings.preview'), [
            'title' => 'Judul yang sudah diketik',
            'category_id' => $job->category_id,
            'region_id' => $job->region_id,
            'description' => 'Uraian',
            'worker_count' => 1,
            'job_type' => 'harian',
            'work_date' => now()->addDay()->toDateString(),
            'start_time' => '08:00',
            'end_time' => '16:00',
            'wage' => 100000,
            'wage_unit' => 'per_hari',
            'payment_method' => 'tunai',
            'payment_time' => 'harian',
            'location_detail' => 'Alamat',
        ])->assertOk();

        $this->get(route('job-postings.create'))->assertSee('Judul yang sudah diketik');
    }

    public function test_detail_lamaran_menampilkan_perjalanannya(): void
    {
        $job = $this->buatLowongan();
        $user = User::factory()->seeker()->identityVerified()->create();
        $lamaran = Application::create(['job_id' => $job->id, 'seeker_profile_id' => $user->seekerProfile()->create()->id]);

        $this->actingAs($job->user)->get(route('applicants.index', $job));
        $this->patch(route('applicants.update', [$job, $lamaran]), ['status' => 'rejected']);

        $this->actingAs($user)->get(route('applications.show', $lamaran))
            ->assertSeeInOrder(['Perjalanan lamaran', 'Terkirim', 'Dilihat', 'Ditolak', 'Cari lowongan lain']);
    }

    public function test_beranda_pencari_menaruh_lamaran_terakhir_di_atas_lowongan_terbaru(): void
    {
        $job = $this->buatLowongan();
        $user = User::factory()->seeker()->identityVerified()->create();
        $profil = $user->seekerProfile()->create();

        $this->actingAs($user)->get('/')
            ->assertSee('Lowongan terbaru')
            ->assertDontSee('Lamaran terakhir Anda')
            ->assertDontSee('Mulai paling dekat');

        Application::create(['job_id' => $job->id, 'seeker_profile_id' => $profil->id]);

        $this->actingAs($user->fresh())->get('/')
            ->assertSeeInOrder(['Lamaran terakhir Anda', $job->title, 'Lowongan terbaru']);
    }

    public function test_lowongan_bergaji_bulanan_menulis_mulai_kerja(): void
    {
        $bulanan = $this->buatLowongan(['title' => 'Penjaga Toko', 'wage_unit' => 'per_bulan']);
        $harian = $this->buatLowongan(['title' => 'Tukang Cat', 'wage_unit' => 'per_hari']);

        $this->get(route('job-postings.public.show', $bulanan))->assertSee('Mulai kerja')->assertDontSee('Tanggal kerja');
        $this->get(route('job-postings.public.show', $harian))->assertSee('Tanggal kerja')->assertDontSee('Mulai kerja');
    }

    public function test_tanya_jawab_bantuan_tampil_dan_suntingan_admin_tidak_ditimpa(): void
    {
        $this->seed(\Database\Seeders\ContentSeeder::class);
        $this->get(route('help.index'))->assertSeeInOrder(['Pertanyaan umum', 'Apakah mencari kerja di KlikKerja berbayar?', 'Bagaimana cara menghapus akun?']);

        \App\Models\Content::first()->update(['body' => 'Disunting Admin']);
        $this->seed(\Database\Seeders\ContentSeeder::class);

        $this->assertSame(8, \App\Models\Content::count());
        $this->assertSame('Disunting Admin', \App\Models\Content::first()->body);
    }

    public function test_beranda_tamu_tanpa_lowongan_menampilkan_pesan_dan_ajakan_memasang(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Belum ada lowongan')
            ->assertSee('Pasang lowongan pertama');
    }

    public function test_setiap_kategori_punya_gambar_sampul(): void
    {
        $this->seed(\Database\Seeders\Modul3Seeder::class);

        $this->assertGreaterThan(0, \App\Models\Category::count());
        foreach (\App\Models\Category::all() as $category) {
            $this->assertFileExists(public_path("images/kategori/{$category->slug}.svg"));
        }
    }
}
