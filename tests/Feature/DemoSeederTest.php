<?php

namespace Tests\Feature;

use App\Enums\ApplicationStatus;
use App\Models\Application;
use App\Models\Category;
use App\Models\EmployerProfile;
use App\Models\JobPosting;
use App\Models\Report;
use App\Models\SupportTicket;
use App\Models\User;
use Database\Seeders\DemoSeeder;
use Database\Seeders\Modul3Seeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use RuntimeException;
use Tests\TestCase;

class DemoSeederTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->app->make(Modul3Seeder::class)->run();
    }

    private function isiDataDemo(): void
    {
        $this->app->make(DemoSeeder::class)->run();
    }

    private function hitung(): array
    {
        return [
            'pengguna' => User::count(),
            'profil pemberi' => EmployerProfile::count(),
            'lowongan' => JobPosting::count(),
            'lamaran' => Application::count(),
            'laporan' => Report::count(),
            'tiket' => SupportTicket::count(),
        ];
    }

    public function test_data_contoh_terisi_dan_tidak_ganda_saat_dijalankan_dua_kali(): void
    {
        $harapan = ['pengguna' => 2, 'profil pemberi' => 1, 'lowongan' => 24, 'lamaran' => 6, 'laporan' => 2, 'tiket' => 2];

        $this->isiDataDemo();
        $this->assertSame($harapan, $this->hitung());

        $this->isiDataDemo();
        $this->assertSame($harapan, $this->hitung());
    }

    public function test_semua_lowongan_tampil_dan_tiap_kategori_punya_tiga(): void
    {
        $this->isiDataDemo();

        $this->assertSame(24, JobPosting::publiclyVisible()->count());
        foreach (Category::all() as $kategori) {
            $this->assertSame(3, JobPosting::where('category_id', $kategori->id)->count(), $kategori->name);
        }
    }

    public function test_riwayat_lamaran_cocok_dengan_statusnya_dan_yang_diterima_tidak_melebihi_kebutuhan(): void
    {
        $this->isiDataDemo();

        foreach (Application::with(['statusLogs', 'job'])->get() as $lamaran) {
            $terakhir = $lamaran->statusLogs->last()?->to_status ?? ApplicationStatus::Sent;
            $this->assertSame($lamaran->status, $terakhir);
            $this->assertLessThan($lamaran->job->worker_count, $lamaran->job->jumlahDiterima());
        }

        foreach (ApplicationStatus::cases() as $status) {
            $this->assertGreaterThan(0, Application::where('status', $status->value)->count(), $status->value);
        }
    }

    public function test_dijalankan_ulang_memajukan_tanggal_tanpa_menimpa_suntingan(): void
    {
        $this->isiDataDemo();
        $lowongan = JobPosting::where('slug', 'demo-tukang-kebun')->firstOrFail();
        $lowongan->update(['work_date' => now()->subDays(3)->toDateString(), 'title' => 'Judul disunting']);
        $pemberi = User::where('email', 'pemberi@klikkerja.test')->firstOrFail();
        $pemberi->forceFill(['whatsapp_number' => '6281299990000'])->save();

        $this->isiDataDemo();

        $this->assertFalse($lowongan->fresh()->sudahLewat());
        $this->assertSame('Judul disunting', $lowongan->fresh()->title);
        $this->assertSame('6281299990000', $pemberi->fresh()->whatsapp_number);
    }

    public function test_di_hosting_menolak_tanpa_kata_sandi_dari_env(): void
    {
        $this->app['env'] = 'production';

        foreach ([null, '', 'pendek'] as $sandi) {
            config(['klikkerja.demo_password' => $sandi]);

            try {
                $this->isiDataDemo();
                $this->fail('Seharusnya menolak.');
            } catch (RuntimeException $e) {
                $this->assertStringContainsString('DEMO_PASSWORD', $e->getMessage());
            }
        }

        $this->assertSame(0, User::count());
    }

    public function test_di_hosting_memakai_kata_sandi_dari_env(): void
    {
        $this->app['env'] = 'production';
        config(['klikkerja.demo_password' => 'sandi-uji-hosting']);

        $this->isiDataDemo();

        $this->assertSame(2, User::count());
        foreach (User::all() as $pengguna) {
            $this->assertTrue(Hash::check('sandi-uji-hosting', $pengguna->password));
        }
    }
}
