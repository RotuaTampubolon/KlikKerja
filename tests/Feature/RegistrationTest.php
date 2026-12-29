<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\URL;
use Tests\Support\MembuatLowongan;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use MembuatLowongan;
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    private function data(array $override = []): array
    {
        return array_merge([
            'name' => 'Siti Aminah',
            'email' => 'siti@example.test',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ], $override);
    }

    private function verifyUrl(User $user, ?string $hash = null): string
    {
        return URL::temporarySignedRoute('verification.verify', now()->addMinutes(60), [
            'id' => $user->id,
            'hash' => $hash ?? sha1($user->email),
        ]);
    }

    public function test_halaman_daftar_bisa_dibuka_tamu(): void
    {
        $this->get('/daftar')->assertOk()->assertSee('Daftar di KlikKerja');
    }

    public function test_halaman_masuk_dan_daftar_punya_pilihan_masuk_atau_daftar(): void
    {
        foreach (['/masuk' => 'login', '/daftar' => 'register'] as $alamat => $aktif) {
            $this->get($alamat)
                ->assertOk()
                ->assertSee('aria-label="Masuk atau daftar"', false)
                ->assertSee('href="'.route($aktif).'" aria-current="page"', false)
                ->assertSee('href="'.route($aktif === 'login' ? 'register' : 'login').'"', false);
        }
    }

    public function test_halaman_daftar_menyediakan_daftar_dengan_google(): void
    {
        $this->get('/daftar')
            ->assertOk()
            ->assertSee('Daftar dengan Google')
            ->assertSee('href="'.route('auth.google.redirect').'"', false);
    }

    public function test_pendaftaran_membuat_akun_belum_terverifikasi_dan_mengirim_email(): void
    {
        Notification::fake();

        $this->post('/daftar', $this->data())->assertRedirect(route('login'));

        $user = User::where('email', 'siti@example.test')->firstOrFail();
        $this->assertNull($user->email_verified_at);
        $this->assertNull($user->role);
        $this->assertTrue(Hash::check('rahasia123', $user->password));
        $this->assertGuest('web'); // belum ada sesi login
        Notification::assertSentTo($user, VerifyEmail::class);
    }

    public function test_konfirmasi_kata_sandi_harus_sama(): void
    {
        $this->post('/daftar', $this->data(['password_confirmation' => 'beda12345']))
            ->assertSessionHasErrors('password');

        $this->assertDatabaseCount('users', 0);
    }

    public function test_kata_sandi_minimal_8_karakter(): void
    {
        $this->post('/daftar', $this->data(['password' => 'pendek', 'password_confirmation' => 'pendek']))
            ->assertSessionHasErrors('password');
    }

    public function test_email_yang_sudah_terdaftar_ditolak(): void
    {
        User::factory()->create(['email' => 'siti@example.test']);

        $this->post('/daftar', $this->data())->assertSessionHasErrors('email');

        $this->assertDatabaseCount('users', 1);
    }

    public function test_email_disimpan_huruf_kecil(): void
    {
        Notification::fake();

        $this->post('/daftar', $this->data(['email' => 'Siti@Example.TEST']));

        $this->assertDatabaseHas('users', ['email' => 'siti@example.test']);
    }

    public function test_peran_tidak_bisa_diselipkan_lewat_formulir(): void
    {
        Notification::fake();

        $this->post('/daftar', $this->data(['role' => 'employer', 'google_id' => 'x']));

        $user = User::where('email', 'siti@example.test')->firstOrFail();
        $this->assertNull($user->role);
        $this->assertNull($user->google_id);
    }

    public function test_tautan_verifikasi_yang_sah_memverifikasi_email(): void
    {
        $user = User::factory()->unverified()->create();

        $this->get($this->verifyUrl($user))->assertRedirect(route('login'));

        $this->assertNotNull($user->fresh()->email_verified_at);
    }

    public function test_tautan_dengan_hash_salah_ditolak(): void
    {
        $user = User::factory()->unverified()->create();

        $this->get($this->verifyUrl($user, 'hash-palsu'))->assertForbidden();

        $this->assertNull($user->fresh()->email_verified_at);
    }

    public function test_tautan_tanpa_tanda_tangan_ditolak(): void
    {
        $user = User::factory()->unverified()->create();

        $this->get("/email/verifikasi/{$user->id}/".sha1($user->email))->assertForbidden();

        $this->assertNull($user->fresh()->email_verified_at);
    }

    public function test_kirim_ulang_hanya_untuk_akun_belum_terverifikasi(): void
    {
        Notification::fake();
        $unverified = User::factory()->unverified()->create();
        $verified = User::factory()->create();

        $this->post('/email/kirim-ulang', ['email' => $unverified->email])->assertRedirect(route('login'));
        $this->post('/email/kirim-ulang', ['email' => $verified->email])->assertRedirect(route('login'));
        $this->post('/email/kirim-ulang', ['email' => 'tidak-ada@example.test'])->assertRedirect(route('login'));

        Notification::assertSentTo($unverified, VerifyEmail::class);
        Notification::assertNotSentTo($verified, VerifyEmail::class);
        Notification::assertCount(1);
    }

    public function test_email_verifikasi_berbahasa_indonesia(): void
    {
        $user = User::factory()->unverified()->create(['name' => 'Siti Aminah']);

        $email = (new VerifyEmail)->toMail($user);

        $this->assertSame('Verifikasi email KlikKerja', $email->subject);
        $this->assertSame('Halo, Siti Aminah.', $email->greeting);
        $this->assertSame('Verifikasi email', $email->actionText);
        $this->assertStringContainsString('/email/verifikasi/'.$user->id.'/', $email->actionUrl);
        $this->assertStringContainsString('60 menit', implode(' ', $email->outroLines));
    }

    public function test_tamu_kembali_ke_lowongan_yang_dibuka_setelah_masuk(): void
    {
        $alamat = route('job-postings.public.show', $this->buatLowongan());
        $user = User::factory()->seeker()->create(['password' => 'rahasia123']);

        $this->get($alamat)->assertOk();

        $this->post('/masuk', ['email' => $user->email, 'password' => 'rahasia123'])->assertRedirect($alamat);
    }

    public function test_pencari_kerja_baru_kembali_ke_lowongan_setelah_memilih_peran(): void
    {
        $alamat = route('job-postings.public.show', $this->buatLowongan());

        $this->get($alamat)->assertOk();

        $this->actingAs(User::factory()->create(['role' => null]))
            ->post('/daftar/peran', ['role' => 'seeker', 'consent' => '1'])
            ->assertSessionHasNoErrors()
            ->assertRedirect($alamat);
    }
}
