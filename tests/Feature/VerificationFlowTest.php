<?php

namespace Tests\Feature;

use App\Enums\VerificationStatus;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

// Halaman verifikasi dari sisi browser: siapa yang boleh membuka dan tahap apa yang tampil.
class VerificationFlowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    private function pencariKerja(): User
    {
        return User::factory()->seeker()->create();
    }

    // verification_status tidak fillable, jadi diubah lewat penugasan langsung (seperti kode server).
    private function denganStatus(User $user, VerificationStatus $status): User
    {
        $user->verification_status = $status;
        $user->save();

        return $user;
    }

    // ---------- Akses halaman ----------

    public function test_tamu_diarahkan_ke_halaman_masuk(): void
    {
        $this->get('/verifikasi')->assertRedirectToRoute('login');
        $this->post('/verifikasi/nomor', ['nomor' => '081234567890'])->assertRedirectToRoute('login');
    }

    public function test_pengguna_tanpa_peran_diarahkan_memilih_peran(): void
    {
        $user = User::factory()->create(['role' => null]);

        $this->actingAs($user)->get('/verifikasi')->assertRedirect('/daftar/peran');
    }

    public function test_pencari_dan_pemberi_kerja_yang_belum_terverifikasi_melihat_form_nomor(): void
    {
        foreach ([$this->pencariKerja(), User::factory()->employer()->create()] as $user) {
            $this->actingAs($user)->get('/verifikasi')
                ->assertOk()
                ->assertSee('Lengkapi nomor WhatsApp')
                ->assertSee('Lanjut');
        }
    }

    public function test_pengguna_terverifikasi_diarahkan_ke_beranda(): void
    {
        $user = $this->denganStatus($this->pencariKerja(), VerificationStatus::Verified);

        $this->actingAs($user)->get('/verifikasi')->assertRedirect('/');
    }

    public function test_pengguna_menunggu_pemeriksaan_tidak_melihat_form_nomor(): void
    {
        $user = $this->denganStatus($this->pencariKerja(), VerificationStatus::Pending);

        $this->actingAs($user)->get('/verifikasi')
            ->assertOk()
            ->assertSee('sedang diperiksa')
            ->assertDontSee('name="nomor"', false);
    }

    // ---------- Judul tiap tahap dan jalan keluar ----------

    public function test_judul_halaman_mengikuti_tahap_verifikasi(): void
    {
        $user = $this->pencariKerja();
        $judul = fn (string $teks) => '<h1 class="text-2xl font-semibold tracking-tight">'.$teks.'</h1>';

        $this->actingAs($user)->get('/verifikasi')->assertSee($judul('Lengkapi nomor WhatsApp'), false);

        $this->post(route('verifikasi.nomor.store'), ['nomor' => '081234567890']);
        $this->get('/verifikasi')->assertSee($judul('Unggah dokumen identitas'), false);

        $this->denganStatus($user, VerificationStatus::Pending);
        $this->get('/verifikasi')
            ->assertSee($judul('Dokumen sedang diperiksa'), false)
            ->assertDontSee('Lengkapi nomor WhatsApp');
    }

    public function test_halaman_verifikasi_punya_tautan_kembali_ke_beranda(): void
    {
        $this->actingAs($this->pencariKerja())->get('/verifikasi')->assertSee('Kembali ke beranda');
    }

    public function test_keluar_membawa_pengguna_ke_beranda_sebagai_tamu(): void
    {
        $this->actingAs($this->pencariKerja())->post(route('logout'))->assertRedirectToRoute('beranda');

        $this->assertGuest();
    }
}
