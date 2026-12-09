<?php

namespace Tests\Feature;

use App\Enums\SanctionType;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Socialite\Contracts\Provider;
use Laravel\Socialite\Contracts\User as SocialiteUser;
use Laravel\Socialite\Facades\Socialite;
use Mockery;
use Tests\TestCase;

class GoogleLoginTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Menggantikan Socialite dengan tiruan: test "menjadi Google" tanpa koneksi sungguhan.
     * $override mengubah data pengguna palsu; $error membuat Google "gagal".
     */
    private function fakeGoogle(array $override = [], ?\Throwable $error = null): void
    {
        $data = array_merge([
            'id' => 'google-123',
            'name' => 'Budi Santoso',
            'email' => 'budi@example.test',
            'avatar' => 'https://example.test/budi.jpg',
        ], $override);

        $googleUser = Mockery::mock(SocialiteUser::class);
        $googleUser->shouldReceive('getId')->andReturn($data['id']);
        $googleUser->shouldReceive('getName')->andReturn($data['name']);
        $googleUser->shouldReceive('getNickname')->andReturn($data['name']);
        $googleUser->shouldReceive('getEmail')->andReturn($data['email']);
        $googleUser->shouldReceive('getAvatar')->andReturn($data['avatar']);

        $provider = Mockery::mock(Provider::class);
        // Kalau controller memakai stateless(), tiruan ini tetap melayani (zeroOrMoreTimes = boleh tidak dipanggil).
        $provider->shouldReceive('stateless')->zeroOrMoreTimes()->andReturnSelf();

        if ($error) {
            $provider->shouldReceive('user')->andThrow($error);
        } else {
            $provider->shouldReceive('user')->andReturn($googleUser);
        }

        Socialite::shouldReceive('driver')->with('google')->andReturn($provider);
    }

    public function test_pengguna_baru_dibuat_dan_diarahkan_memilih_peran(): void
    {
        $this->fakeGoogle();

        $this->get('/auth/google/callback')->assertRedirect('/daftar/peran');

        $this->assertAuthenticated('web');
        $this->assertDatabaseHas('users', [
            'google_id' => 'google-123',
            'email' => 'budi@example.test',
            'name' => 'Budi Santoso',
            'avatar_url' => 'https://example.test/budi.jpg',
            'role' => null, // peran dipilih sekali di langkah berikutnya, bukan di sini
        ]);
    }

    public function test_pengguna_lama_tidak_digandakan(): void
    {
        User::factory()->seeker()->create(['google_id' => 'google-123', 'email' => 'budi@example.test']);
        $this->fakeGoogle();

        $response = $this->get('/auth/google/callback');

        $this->assertAuthenticated('web');
        $this->assertDatabaseCount('users', 1); // firstOrCreate lewat google_id
        // Sudah punya peran, jadi tidak dikirim lagi ke halaman pilih peran.
        $this->assertNotSame(url('/daftar/peran'), $response->headers->get('Location'));
    }

    public function test_pengguna_diblokir_ditolak_sebelum_login(): void
    {
        $user = User::factory()->seeker()->create(['google_id' => 'google-123', 'email' => 'budi@example.test']);
        $user->sanctions()->create(['type' => SanctionType::Ban, 'reason' => 'Penipuan']);
        $this->fakeGoogle();

        $this->get('/auth/google/callback')->assertRedirectToRoute('login');

        $this->assertGuest('web'); // tidak sempat login sama sekali
    }

    public function test_kegagalan_dari_google_tidak_menjadi_error_500(): void
    {
        $this->fakeGoogle(error: new \RuntimeException('Google menolak'));

        $this->get('/auth/google/callback')
            ->assertRedirectToRoute('login')
            ->assertSessionHasErrors('google');

        $this->assertGuest('web');
        $this->assertDatabaseCount('users', 0);
    }

    public function test_pengguna_yang_sudah_login_tidak_perlu_masuk_lagi(): void
    {
        $user = User::factory()->seeker()->create();

        // redirectUsersTo: halaman masuk bukan untuk yang sudah login.
        $this->actingAs($user, 'web')->get('/masuk')->assertRedirect('/');
    }

    public function test_akun_google_baru_emailnya_langsung_terverifikasi(): void
    {
        $this->fakeGoogle();

        $this->get('/auth/google/callback');

        $this->assertNotNull(User::where('google_id', 'google-123')->first()->email_verified_at);
    }

    public function test_akun_kata_sandi_dengan_email_sama_ditautkan_bukan_digandakan(): void
    {
        $existing = User::factory()->seeker()->create(['email' => 'budi@example.test']);
        $this->fakeGoogle();

        $this->get('/auth/google/callback')->assertRedirect('/');

        $this->assertDatabaseCount('users', 1);
        $existing->refresh();
        $this->assertSame('google-123', $existing->google_id);
        $this->assertNotNull($existing->password); // email terverifikasi: kata sandi tetap ada
        $this->assertAuthenticatedAs($existing, 'web');
    }

    public function test_akun_dengan_email_belum_terverifikasi_kehilangan_kata_sandi_saat_ditautkan(): void
    {
        $existing = User::factory()->unverified()->create(['email' => 'budi@example.test']);
        $this->fakeGoogle();

        $this->get('/auth/google/callback');

        $existing->refresh();
        $this->assertSame('google-123', $existing->google_id);
        $this->assertNotNull($existing->email_verified_at);
        $this->assertNull($existing->password); // pembajak tidak bisa lagi masuk dengan kata sandinya
    }

    public function test_email_yang_sudah_terhubung_ke_google_lain_ditolak(): void
    {
        User::factory()->create(['email' => 'budi@example.test', 'google_id' => 'google-lain']);
        $this->fakeGoogle();

        $this->get('/auth/google/callback')
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('google');

        $this->assertGuest('web');
        $this->assertDatabaseCount('users', 1);
    }
}
