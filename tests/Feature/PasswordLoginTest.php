<?php

namespace Tests\Feature;

use App\Enums\SanctionType;
use App\Models\Admin;
use App\Models\User;
use App\Models\UserSanction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PasswordLoginTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    public function test_login_benar_tanpa_peran_diarahkan_memilih_peran(): void
    {
        $user = User::factory()->create(); // kata sandi bawaan factory: "password"

        $this->post('/masuk', ['email' => $user->email, 'password' => 'password'])
            ->assertRedirect('/daftar/peran');

        $this->assertAuthenticatedAs($user, 'web');
    }

    public function test_login_benar_dengan_peran_masuk_ke_beranda(): void
    {
        $user = User::factory()->seeker()->create();

        $this->post('/masuk', ['email' => $user->email, 'password' => 'password'])
            ->assertRedirect('/');

        $this->assertAuthenticatedAs($user, 'web');
    }

    public function test_kata_sandi_salah_dan_email_tidak_dikenal_mendapat_pesan_sama(): void
    {
        $user = User::factory()->create();
        $pesan = 'Email atau kata sandi salah.';

        $this->post('/masuk', ['email' => $user->email, 'password' => 'salah-total'])
            ->assertSessionHasErrors(['email' => $pesan]);
        $this->post('/masuk', ['email' => 'tidak-ada@example.test', 'password' => 'password'])
            ->assertSessionHasErrors(['email' => $pesan]);

        $this->assertGuest('web');
    }

    public function test_akun_google_tanpa_kata_sandi_tidak_bisa_masuk_dengan_kata_sandi(): void
    {
        $user = User::factory()->create(['password' => null, 'google_id' => 'google-1']);

        $this->post('/masuk', ['email' => $user->email, 'password' => 'apa-saja'])
            ->assertSessionHasErrors('email');

        $this->assertGuest('web');
    }

    public function test_email_belum_terverifikasi_tidak_bisa_masuk(): void
    {
        $user = User::factory()->unverified()->create();

        $this->post('/masuk', ['email' => $user->email, 'password' => 'password'])
            ->assertSessionHasErrors('email')
            ->assertSessionHas('unverified', true);

        $this->assertGuest('web');
    }

    public function test_akun_diblokir_tidak_bisa_masuk(): void
    {
        $user = User::factory()->seeker()->create();
        $admin = Admin::create(['name' => 'Admin Uji', 'email' => 'admin@example.test', 'password' => 'rahasia123']);

        $sanction = new UserSanction(['type' => SanctionType::Ban, 'reason' => 'Penipuan']);
        $sanction->admin_id = $admin->id;
        $user->sanctions()->save($sanction);

        $this->post('/masuk', ['email' => $user->email, 'password' => 'password'])
            ->assertSessionHasErrors('email');

        $this->assertGuest('web');
    }

    public function test_percobaan_beruntun_dibatasi(): void
    {
        $user = User::factory()->create();

        for ($i = 0; $i < 5; $i++) {
            $this->post('/masuk', ['email' => $user->email, 'password' => 'salah']);
        }

        $this->post('/masuk', ['email' => $user->email, 'password' => 'password'])
            ->assertStatus(429);
    }

    public function test_pengguna_yang_sudah_login_dialihkan_dari_formulir_masuk(): void
    {
        $user = User::factory()->seeker()->create();

        $this->actingAs($user, 'web')
            ->post('/masuk', ['email' => $user->email, 'password' => 'password'])
            ->assertRedirect('/');
    }
}
