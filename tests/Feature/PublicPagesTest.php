<?php

namespace Tests\Feature;

use App\Enums\VerificationStatus;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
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

    public function test_beranda_tamu_melihat_tombol_masuk_dan_pencarian_lowongan(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Mau melamar atau memasang lowongan?')
            ->assertDontSee('Masuk dengan Google')   // tautannya ke halaman Masuk, bukan langsung ke Google
            ->assertSee(route('login'))
            ->assertSee('action="'.route('job-postings.public.index').'"', false)   // false = jangan di-escape: cari tag HTML apa adanya
            ->assertSeeInOrder(['name="q"', 'name="region"', 'name="category"'], false);
    }

    public function test_beranda_pengguna_belum_terverifikasi_diajak_melengkapi_verifikasi(): void
    {
        $this->actingAs(User::factory()->seeker()->create())->get('/')
            ->assertOk()
            ->assertSee('Lengkapi verifikasi akun')
            ->assertSee(route('verifikasi.show'))
            ->assertDontSee('Mau melamar atau memasang lowongan?');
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
            ->assertSee('Jangan membayar biaya apa pun')
            ->assertSee('KlikKerja tidak mengurus pembayaran upah');
    }

    public function test_beranda_menjelaskan_layanan_dan_menautkan_cara_kerja(): void
    {
        $this->get('/')
            ->assertSee('mempertemukan pencari kerja harian')
            ->assertSee('Baca cara kerjanya');
    }

    public function test_syarat_ketentuan_menampilkan_versi_dari_config_dan_syarat_verifikasi(): void
    {
        $this->get('/syarat-ketentuan')
            ->assertSee(config('legal.terms_version'))     // satu sumber nilai dengan pencatatan persetujuan
            ->assertSee('wajib mengisi nomor WhatsApp yang aktif')
            ->assertDontSee('draf');
    }

    public function test_kebijakan_privasi_menyatakan_akses_dokumen_dan_masa_simpan(): void
    {
        $this->get('/kebijakan-privasi')
            ->assertSee(config('legal.privacy_version'))
            ->assertSee('hanya dapat dibuka oleh Admin yang berwenang')
            ->assertSee('lalu dihapus saat akun dihapus'); // perilakunya diuji di IntegrationTest
    }

    public function test_navigasi_dan_footer_menautkan_halaman_lain(): void
    {
        $this->get('/')
            ->assertSee(route('cara-kerja'))
            ->assertSee(route('syarat'))
            ->assertSee(route('privasi'));
    }

    public function test_halaman_menyebut_masuk_dengan_email_selain_google(): void
    {
        $this->get('/cara-kerja')->assertSee('Daftar dengan email atau akun Google');
        $this->get('/syarat-ketentuan')->assertSee('Pengguna masuk dengan email dan kata sandi, atau dengan akun Google');
        $this->get('/kebijakan-privasi')->assertSee('Jika Anda masuk dengan Google, juga foto profil');

        $this->actingAs(User::factory()->seeker()->create(['google_id' => null]))->get('/pengaturan')
            ->assertOk()
            ->assertDontSee('mengikuti akun Google');
    }

    public function test_halaman_galat_berbahasa_indonesia(): void
    {
        config(['app.debug' => false]);

        foreach ([419 => 'Halaman ini sudah kedaluwarsa', 429 => 'Terlalu banyak percobaan', 500 => 'Terjadi kesalahan di server'] as $kode => $teks) {
            Route::get("/uji-galat-{$kode}", fn () => abort($kode));

            $this->get("/uji-galat-{$kode}")->assertStatus($kode)->assertSee($teks);
        }
    }

    public function test_halaman_publik_punya_deskripsi_untuk_mesin_pencari(): void
    {
        $this->get('/')->assertSee('<meta name="description" content="', false);
    }
}
