<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Tests\TestCase;

class PasswordResetTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    private function gantiSandi(User $user, string $token, string $sandi = 'sandi-baru-1')
    {
        return $this->post(route('password.update'), [
            'token' => $token,
            'email' => $user->email,
            'password' => $sandi,
            'password_confirmation' => $sandi,
        ]);
    }

    public function test_halaman_masuk_menautkan_ke_lupa_kata_sandi(): void
    {
        $this->get(route('login'))->assertOk()->assertSee(route('password.request'));
        $this->get(route('password.request'))->assertOk()->assertSee('Lupa kata sandi');
    }

    public function test_tautan_dikirim_dalam_bahasa_indonesia_dan_membuka_halaman_kata_sandi_baru(): void
    {
        Notification::fake();
        $user = User::factory()->seeker()->create();

        $this->post(route('password.email'), ['email' => strtoupper($user->email)])
            ->assertRedirect(route('password.request'))->assertSessionHas('status');

        Notification::assertSentTo($user, ResetPassword::class, function (ResetPassword $n) use ($user) {
            $email = $n->toMail($user);
            $this->assertSame('Atur ulang kata sandi KlikKerja', $email->subject);
            $this->get($email->actionUrl)->assertOk()->assertSee('Kata sandi baru')->assertSee($user->email);

            return true;
        });
    }

    public function test_jawaban_sama_untuk_email_yang_tidak_terdaftar(): void
    {
        Notification::fake();
        $user = User::factory()->create();

        $this->post(route('password.email'), ['email' => $user->email]);
        $terdaftar = session('status');
        $this->post(route('password.email'), ['email' => 'tidak-ada@example.test'])->assertSessionHasNoErrors();

        $this->assertNotNull($terdaftar);
        $this->assertSame($terdaftar, session('status'));
        Notification::assertCount(1);
    }

    public function test_kata_sandi_berganti_dan_tautan_hanya_sekali_pakai(): void
    {
        $user = User::factory()->seeker()->create();
        $token = Password::createToken($user);

        $this->gantiSandi($user, $token)->assertRedirect(route('login'))->assertSessionHas('status');
        $this->assertTrue(Hash::check('sandi-baru-1', $user->fresh()->password));
        $this->assertGuest('web');

        $this->gantiSandi($user, $token, 'sandi-lain-2')->assertSessionHasErrors('email');
        $this->assertTrue(Hash::check('sandi-baru-1', $user->fresh()->password));

        $this->post(route('login.store'), ['email' => $user->email, 'password' => 'sandi-baru-1']);
        $this->assertAuthenticatedAs($user, 'web');
    }

    public function test_tautan_kedaluwarsa_setelah_60_menit(): void
    {
        $user = User::factory()->create();
        $token = Password::createToken($user);
        $this->travel(61)->minutes();

        $this->gantiSandi($user, $token)->assertSessionHasErrors('email');
        $this->assertTrue(Hash::check('password', $user->fresh()->password));
    }

    public function test_kata_sandi_baru_minimal_8_karakter(): void
    {
        $user = User::factory()->create();
        $token = Password::createToken($user);

        $this->gantiSandi($user, $token, '1234567')->assertSessionHasErrors('password');
        $this->gantiSandi($user, $token, '12345678')->assertSessionHasNoErrors();
    }

    public function test_perangkat_lain_dikeluarkan_setelah_kata_sandi_berganti(): void
    {
        config(['session.driver' => 'database']);
        [$user, $lain] = User::factory()->count(2)->create();
        foreach ([$user, $lain] as $pemilik) {
            $pemilik->createToken('api');
            DB::table('sessions')->insert([
                'id' => "sesi-{$pemilik->id}", 'user_id' => $pemilik->id, 'payload' => '', 'last_activity' => time(),
            ]);
        }
        $rememberLama = $user->remember_token;

        $this->gantiSandi($user, Password::createToken($user))->assertSessionHasNoErrors();

        $this->assertDatabaseMissing('sessions', ['id' => "sesi-{$user->id}"]);
        $this->assertDatabaseHas('sessions', ['id' => "sesi-{$lain->id}"]);
        $this->assertSame(0, $user->tokens()->count());
        $this->assertSame(1, $lain->tokens()->count());
        $this->assertNotSame($rememberLama, $user->fresh()->remember_token);
    }

    public function test_tautan_dari_email_sekaligus_membuktikan_email(): void
    {
        $user = User::factory()->unverified()->create();

        $this->gantiSandi($user, Password::createToken($user))->assertSessionHasNoErrors();

        $this->assertNotNull($user->fresh()->email_verified_at);
    }
}
