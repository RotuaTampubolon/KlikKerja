<?php

namespace Tests\Feature\Api;

use App\Enums\SanctionType;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\PersonalAccessToken;
use Tests\TestCase;

class AuthApiTest extends TestCase
{
    use RefreshDatabase;

    private function login(User $user, string $sandi = 'password')
    {
        return $this->postJson('/api/v1/login', ['email' => $user->email, 'password' => $sandi]);
    }

    private function blokir(User $user): void
    {
        $user->sanctions()->make(['type' => SanctionType::Ban, 'reason' => 'Penipuan'])->save();
    }

    public function test_login_memberi_token_yang_bisa_dipakai(): void
    {
        $user = User::factory()->seeker()->create();

        $token = $this->login($user)
            ->assertOk()
            ->assertJsonPath('data.user.role', 'seeker')
            ->assertJsonMissingPath('data.user.password')
            ->json('data.token');

        $this->withToken($token)->getJson('/api/v1/me')->assertOk()->assertJsonPath('data.id', $user->id);
    }

    public function test_kata_sandi_salah_ditolak_401(): void
    {
        $this->login(User::factory()->create(), 'salah')->assertUnauthorized();

        $this->assertSame(0, PersonalAccessToken::count());
    }

    public function test_login_tanpa_email_ditolak_422(): void
    {
        $this->postJson('/api/v1/login', [])->assertUnprocessable()->assertJsonValidationErrors(['email', 'password']);
    }

    public function test_email_belum_diverifikasi_ditolak_403(): void
    {
        $this->login(User::factory()->unverified()->create())->assertForbidden();
    }

    public function test_akun_diblokir_tidak_bisa_login(): void
    {
        $user = User::factory()->create();
        $this->blokir($user);

        $this->login($user)->assertForbidden();
    }

    public function test_token_lama_tidak_berlaku_setelah_akun_diblokir(): void
    {
        $user = User::factory()->create();
        $token = $this->login($user)->json('data.token');
        $this->blokir($user);

        $this->withToken($token)->getJson('/api/v1/me')->assertForbidden();
    }

    public function test_logout_menghapus_token_yang_dipakai(): void
    {
        $token = $this->login(User::factory()->create())->json('data.token');

        $this->withToken($token)->postJson('/api/v1/logout')->assertNoContent();

        $this->assertSame(0, PersonalAccessToken::count());
    }

    public function test_tanpa_token_ditolak_401(): void
    {
        $this->getJson('/api/v1/me')->assertUnauthorized();
    }

    public function test_percobaan_login_dibatasi_429(): void
    {
        $user = User::factory()->create();

        foreach (range(1, 5) as $ke) {
            $this->login($user, 'salah')->assertUnauthorized();
        }

        $this->login($user, 'salah')->assertTooManyRequests();
    }
}
