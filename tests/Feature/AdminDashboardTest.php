<?php

namespace Tests\Feature;

use App\Enums\AdminTaskStatus;
use App\Enums\AdminTaskType;
use App\Enums\VerificationStatus;
use App\Models\Admin;
use App\Models\AdminTask;
use App\Models\User;
use App\Models\Verification;
use App\Services\AdminTaskQueue;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

// Test dashboard Admin: angka-angkanya benar, dan data modul lain yang belum ada tidak dipalsukan.
class AdminDashboardTest extends TestCase
{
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
    private function pengajuan(User $user, VerificationStatus $status): void
    {
        $v = new Verification(['phone_number' => '6281234567890', 'ktp_path' => 'ktp/a.jpg', 'selfie_path' => 'selfie/a.jpg']);
        $v->user_id = $user->id;
        $v->forceFill(['status' => $status])->save();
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

    public function test_angka_pengguna_dan_antrean_verifikasi_dihitung_dengan_benar(): void
    {
        [$a, $b] = User::factory()->seeker()->count(2)->create()->all();
        $pemberi = User::factory()->employer()->create();

        $this->pengajuan($a, VerificationStatus::Pending);
        $this->pengajuan($b, VerificationStatus::Pending);
        $this->pengajuan($pemberi, VerificationStatus::Verified); // sudah selesai: tidak ikut antrean

        $kartu = $this->kartu();

        $this->assertSame(3, $kartu['Pengguna']['nilai']);
        $this->assertSame('2 Pencari Kerja, 1 Pemberi Kerja', $kartu['Pengguna']['keterangan']);
        $this->assertSame(2, $kartu['Antrean verifikasi']['nilai']);
    }

    public function test_laporan_masuk_dihitung_dari_antrean_admin_yang_belum_selesai(): void
    {
        AdminTaskQueue::push(AdminTaskType::Report, 'report', 1);
        AdminTaskQueue::push(AdminTaskType::Report, 'report', 2);
        AdminTaskQueue::push(AdminTaskType::Report, 'report', 3);
        AdminTaskQueue::push(AdminTaskType::Ticket, 'ticket', 1);   // jenis lain: tidak dihitung

        // Satu laporan sudah selesai ditangani: tidak ikut dihitung.
        $selesai = AdminTask::where('ref_type', 'report')->where('ref_id', 3)->first();
        $selesai->status = AdminTaskStatus::Done;
        $selesai->save();

        $this->assertSame(2, $this->kartu()['Laporan masuk']['nilai']);
    }

    public function test_data_modul_lain_yang_belum_ada_bernilai_null_bukan_nol(): void
    {
        // Admin dibuat SEKALI lalu dipakai ulang. Membuat Admin kedua dengan email yang sama
        // melanggar kolom UNIQUE (admins.email).
        $this->actingAs($this->admin(), 'admin');

        $respons = $this->get('/admin');
        $respons->assertOk()->assertSee('Belum tersedia');

        $kartu = collect($respons->viewData('kartu'))->keyBy('judul');

        // NULL = "belum tersedia". Menampilkan 0 akan menyesatkan.
        $this->assertNull($kartu['Lowongan aktif']['nilai']);
        $this->assertNull($kartu['Lamaran']['nilai']);
        $this->assertNull($kartu['Lowongan perlu ditinjau']['nilai']);
    }

    public function test_kartu_antrean_verifikasi_punya_tautan_ke_halaman_antrean(): void
    {
        $this->actingAs($this->admin(), 'admin')->get('/admin')
            ->assertSee(route('admin.verifikasi.index'));
    }
}
