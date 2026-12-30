<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\User;
use App\Models\Verification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

// Pengujian keamanan dasar modul Verifikasi dan Keamanan (kriteria penyelesaian Anggota 2).
class SecurityBasicsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    // Semua alamat Admin yang kita (dan Rotua) buat. [metode, alamat].
    // Id 1 sengaja tidak ada di database: penjagaan akses harus bekerja SEBELUM data dicari.
    private function alamatAdmin(): array
    {
        return [
            ['get', '/admin'],
            ['get', '/admin/verifikasi'],
            ['get', '/admin/verifikasi/1'],
            ['post', '/admin/verifikasi/1/setujui'],
            ['post', '/admin/verifikasi/1/tolak'],
        ];
    }

    public function test_semua_alamat_admin_menolak_tamu(): void
    {
        foreach ($this->alamatAdmin() as [$metode, $alamat]) {
            $this->{$metode}($alamat)->assertRedirectToRoute('admin.login');
        }
    }

    public function test_semua_alamat_admin_menolak_pengguna_biasa(): void
    {
        $this->actingAs(User::factory()->seeker()->create());

        foreach ($this->alamatAdmin() as [$metode, $alamat]) {
            $this->{$metode}($alamat)->assertRedirectToRoute('admin.login');
        }
    }

    public function test_pengisian_nomor_dibatasi_10_kali_per_menit(): void
    {
        $this->actingAs(User::factory()->seeker()->create());

        // Nomor tidak valid: ditolak validasi, tetapi tetap MENGHITUNG sebagai permintaan.
        for ($i = 1; $i <= 10; $i++) {
            $this->post(route('verifikasi.nomor.store'), ['nomor' => 'x'])->assertRedirect();
        }

        $this->post(route('verifikasi.nomor.store'), ['nomor' => 'x'])->assertStatus(429); // 429 = Too Many Requests
    }

    public function test_unggah_dokumen_dibatasi_5_kali_per_menit(): void
    {
        $this->actingAs(User::factory()->seeker()->create());

        for ($i = 1; $i <= 5; $i++) {
            $this->post(route('verifikasi.dokumen.store'), [])->assertRedirect();
        }

        $this->post(route('verifikasi.dokumen.store'), [])->assertStatus(429);
    }

    public function test_nama_pengguna_berisi_skrip_ditampilkan_sebagai_teks_bukan_dijalankan(): void
    {
        // Pengguna jahat mendaftar dengan nama berisi tag skrip, berharap dijalankan di browser Admin.
        $user = User::factory()->seeker()->create(['name' => '<script>alert(1)</script>']);
        $v = new Verification(['phone_number' => '6281234567890', 'ktp_path' => 'ktp/a.jpg', 'selfie_path' => 'selfie/a.jpg']);
        $v->user_id = $user->id;
        $v->save();

        $admin = Admin::create(['name' => 'Admin Uji', 'email' => 'admin@example.test', 'password' => 'rahasia123']);

        // false = cari HTML apa adanya (jangan di-escape oleh assertion).
        $this->actingAs($admin, 'admin')->get(route('admin.verifikasi.index'))
            ->assertDontSee('<script>alert(1)</script>', false)               // tidak ada tag skrip hidup
            ->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false);       // tampil sebagai teks biasa
    }
}