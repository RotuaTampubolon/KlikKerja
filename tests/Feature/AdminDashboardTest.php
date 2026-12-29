<?php

namespace Tests\Feature;

use App\Enums\AdminTaskType;
use App\Enums\ApplicationStatus;
use App\Enums\VerificationStatus;
use App\Models\Admin;
use App\Models\Application;
use App\Models\Category;
use App\Models\User;
use App\Models\Verification;
use App\Services\AdminTaskQueue;
use App\Services\AuditLogger;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Support\MembuatLowongan;
use Tests\TestCase;

// Test dashboard Admin: angka-angkanya benar.
class AdminDashboardTest extends TestCase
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

    // Membuat satu pengajuan verifikasi milik $user dengan status tertentu.
    private function pengajuan(User $user, VerificationStatus $status): Verification
    {
        $v = new Verification(['phone_number' => '6281234567890', 'ktp_path' => 'ktp/a.jpg', 'selfie_path' => 'selfie/a.jpg']);
        $v->user_id = $user->id;
        $v->forceFill(['status' => $status])->save();

        return $v;
    }

    // Mengambil kartu dari data yang dikirim ke view, diindeks menurut judulnya.
    // Memeriksa DATA (bukan teks HTML) membuat test tidak rapuh terhadap perubahan tampilan.
    private function kartu(): array
    {
        $respons = $this->actingAs($this->admin(), 'admin')->get('/admin');
        $respons->assertOk();

        return collect($respons->viewData('kartu'))->keyBy('judul')->all();
    }

    public function test_dashboard_menampilkan_judul_dan_nama_admin(): void
    {
        $this->actingAs($this->admin(), 'admin')->get('/admin')
            ->assertOk()
            ->assertSee('Dashboard Admin')
            ->assertSee('Masuk sebagai Admin Uji');
    }

    public function test_kartu_pengguna_menjelaskan_peran_dan_yang_belum_memilih(): void
    {
        User::factory()->seeker()->count(2)->create();
        User::factory()->employer()->create(['created_at' => now()->subDays(8)]);
        User::factory()->create(['created_at' => now()->subDays(6)]);

        $kartu = $this->kartu()['Pengguna'];

        $this->assertSame(4, $kartu['nilai']);
        $this->assertSame(3, $kartu['baru']); // 8 hari lalu tidak ikut hitungan 7 hari terakhir
        $this->assertSame('2 Pencari Kerja, 1 Pemberi Kerja, 1 belum memilih peran', $kartu['keterangan']);
    }

    public function test_kartu_lowongan_dan_lamaran_dihitung_dari_data_asli(): void
    {
        $dilamar = $this->buatLowongan();
        $this->buatLowongan();
        $this->buatLowongan(['is_hidden' => true]);
        $profil = User::factory()->seeker()->create()->seekerProfile()->create();
        Application::create(['job_id' => $dilamar->id, 'seeker_profile_id' => $profil->id]);

        $kartu = $this->kartu();

        $this->assertSame(['Pengguna', 'Lowongan aktif', 'Lamaran', 'Lamaran diterima'], array_keys($kartu));
        $this->assertSame(2, $kartu['Lowongan aktif']['nilai']);
        $this->assertSame('1 belum ada pelamar', $kartu['Lowongan aktif']['keterangan']);
        $this->assertSame(1, $kartu['Lamaran']['nilai']);
        $this->assertSame(1, $kartu['Lamaran']['baru']);
    }

    public function test_kartu_lamaran_diterima_dihitung_dari_status_dan_waktu_diterima(): void
    {
        $job = $this->buatLowongan();
        // Diterima kemarin, diterima 8 hari lalu, dan masih menunggu.
        foreach ([1, 8, null] as $hari) {
            $profil = User::factory()->seeker()->create()->seekerProfile()->create();
            $lamaran = Application::create(['job_id' => $job->id, 'seeker_profile_id' => $profil->id]);
            if ($hari !== null) {
                $lamaran->forceFill(['status' => ApplicationStatus::Accepted])->save();
                $lamaran->statusLogs()->create(['from_status' => 'sent', 'to_status' => 'accepted', 'changed_by' => $job->user_id])
                    ->forceFill(['created_at' => now()->subDays($hari)])->save();
            }
        }

        $kartu = $this->kartu()['Lamaran diterima'];

        $this->assertSame(2, $kartu['nilai']);
        $this->assertSame(1, $kartu['baru']);
    }

    public function test_grafik_harian_berisi_30_hari_termasuk_hari_tanpa_data(): void
    {
        $this->buatLowongan();
        $this->buatLowongan();
        // Hari ke-30 (paling awal) ikut, hari ke-31 tidak.
        $this->buatLowongan()->forceFill(['created_at' => now()->startOfDay()->subDays(29)])->save();
        $this->buatLowongan()->forceFill(['created_at' => now()->startOfDay()->subDays(29)->subSecond()])->save();

        $harian = $this->actingAs($this->admin(), 'admin')->get('/admin')->viewData('harian');

        $this->assertCount(30, $harian);
        $this->assertSame(now()->toDateString(), $harian[29]['tanggal']);
        $this->assertSame(2, $harian[29]['lowongan']);
        $this->assertSame(1, $harian[0]['lowongan']);
        $this->assertSame(3, array_sum(array_column($harian, 'lowongan')));
        $this->assertSame(0, array_sum(array_column($harian, 'lamaran')));
    }

    public function test_grafik_kategori_hanya_menghitung_lowongan_yang_tampil(): void
    {
        $kuliner = Category::create(['name' => 'Kuliner', 'slug' => 'kuliner-uji']);
        $tani = Category::create(['name' => 'Pertanian', 'slug' => 'tani-uji']);
        $kosong = Category::create(['name' => 'Kosong', 'slug' => 'kosong-uji']);
        $this->buatLowongan(['category_id' => $tani->id]);
        $this->buatLowongan(['category_id' => $kuliner->id]);
        $this->buatLowongan(['category_id' => $kuliner->id]);
        $this->buatLowongan(['category_id' => $kosong->id, 'is_hidden' => true]);

        $kategori = $this->actingAs($this->admin(), 'admin')->get('/admin')->viewData('kategori');

        $this->assertSame([['nama' => 'Kuliner', 'jumlah' => 2], ['nama' => 'Pertanian', 'jumlah' => 1]], $kategori);
    }

    public function test_pekerjaan_ditandai_lama_setelah_dua_hari(): void
    {
        $user = User::factory()->seeker()->create();
        foreach ([2 => 'Baru', 3 => 'Lama'] as $hari => $judul) {
            $tiket = $user->supportTickets()->create(['subject' => $judul, 'message' => 'Tolong.']);
            AdminTaskQueue::push(AdminTaskType::Ticket, 'support_ticket', $tiket->id)
                ->forceFill(['created_at' => now()->subDays($hari)->addMinute()])->save();
        }
        // "Lama" baru lewat 2 hari lebih; "Baru" belum genap 2 hari.
        $daftar = collect($this->actingAs($this->admin(), 'admin')->get('/admin')->viewData('perluDitangani'))->pluck('lama', 'judul');

        $this->assertTrue($daftar['Tiket: Lama']);
        $this->assertFalse($daftar['Tiket: Baru']);
    }

    public function test_aktivitas_terbaru_berasal_dari_data_asli_dan_urut_terbaru(): void
    {
        $user = User::factory()->seeker()->create(['name' => 'Sari Dewi', 'created_at' => now()->subHours(5)]);
        $v = $this->pengajuan($user, VerificationStatus::Pending);
        $this->travel(-1)->hours();
        AuditLogger::log($user, 'verification.submitted', $v);
        $this->travelBack();
        // Dibuka-lihat saja: terlalu sering dan tidak mengubah apa pun, jadi tidak ditampilkan.
        AuditLogger::log($this->admin(), 'verification.document_viewed', $v);

        $aktivitas = $this->actingAs(Admin::sole(), 'admin')->get('/admin')->assertOk()
            ->assertSee('Aktivitas terbaru')->viewData('aktivitas');

        $this->assertSame(['Pengajuan verifikasi masuk', 'Pengguna baru mendaftar'], array_column($aktivitas, 'judul'));
        $this->assertSame(['Sari Dewi', 'Sari Dewi'], array_column($aktivitas, 'rincian'));
    }

    public function test_aktivitas_tetap_tampil_walau_objeknya_sudah_dihapus(): void
    {
        $user = User::factory()->seeker()->create();
        AuditLogger::log($this->admin(), 'user.deleted', $user);
        $user->delete();

        $this->actingAs(Admin::sole(), 'admin')->get('/admin')->assertOk()->assertSee('Akun dihapus permanen');
    }

    public function test_dashboard_kosong_tetap_bisa_dibuka(): void
    {
        $this->actingAs($this->admin(), 'admin')->get('/admin')->assertOk()
            ->assertSee('Semua sudah ditangani')->assertSee('Belum ada aktivitas');
    }
}
