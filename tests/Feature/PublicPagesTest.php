<?php

namespace Tests\Feature;

use App\Enums\VerificationStatus;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

// Test halaman publik: bisa dibuka tanpa login, isinya sesuai PRD, dan tidak mengarang janji hukum.
class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_empat_halaman_publik_bisa_dibuka_tamu_tanpa_login(): void
    {
        foreach (['/', '/cara-kerja', '/syarat-ketentuan', '/kebijakan-privasi'] as $alamat) {
            $this->get($alamat)->assertOk();
        }
    }

    public function test_beranda_tamu_melihat_tombol_masuk_dan_tidak_ada_pencarian_lowongan(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Masuk dengan Google')
            ->assertSee(route('login'))
            ->assertDontSee('type="search"', false);   // false = jangan di-escape: cari tag HTML apa adanya
    }

    public function test_beranda_pengguna_belum_terverifikasi_diajak_melengkapi_verifikasi(): void
    {
        $this->actingAs(User::factory()->seeker()->create())->get('/')
            ->assertOk()
            ->assertSee('Lengkapi verifikasi akun')
            ->assertSee(route('verifikasi.show'))
            ->assertDontSee('Masuk dengan Google');
    }

    public function test_beranda_pengguna_terverifikasi_melihat_pesan_bukan_ajakan(): void
    {
        $user = User::factory()->seeker()->create();
        $user->verification_status = VerificationStatus::Verified;
        $user->save();

        $this->actingAs($user)->get('/')
            ->assertOk()
            ->assertSee('Akun Anda sudah terverifikasi.')
            ->assertDontSee('Lengkapi verifikasi akun');
    }

    public function test_cara_kerja_memuat_dua_alur_dan_edukasi_keselamatan(): void
    {
        $this->get('/cara-kerja')
            ->assertSee('Untuk pencari kerja')
            ->assertSee('Untuk pemberi kerja')
            ->assertSee('Jangan membayar biaya apa pun');
    }

    public function test_syarat_ketentuan_menampilkan_versi_dari_config_dan_status_draf(): void
    {
        $this->get('/syarat-ketentuan')
            ->assertSee(config('legal.terms_version'))     // satu sumber nilai dengan pencatatan persetujuan
            ->assertSee('masih berupa draf');
    }

    public function test_kebijakan_privasi_menyatakan_akses_dokumen_dan_tidak_mengarang_masa_simpan(): void
    {
        $this->get('/kebijakan-privasi')
            ->assertSee(config('legal.privacy_version'))
            ->assertSee('hanya dapat dibuka oleh Admin yang berwenang')
            ->assertSee('akan ditetapkan sebelum peluncuran'); // keputusan retensi memang belum ada
    }

    public function test_navigasi_dan_footer_menautkan_halaman_lain(): void
    {
        $this->get('/')
            ->assertSee(route('cara-kerja'))
            ->assertSee(route('syarat'))
            ->assertSee(route('privasi'));
    }
}