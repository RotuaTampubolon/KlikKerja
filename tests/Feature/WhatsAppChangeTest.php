<?php

namespace Tests\Feature;

use App\Models\User;
use App\Services\Otp\OtpSender;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

// Ganti nomor WhatsApp lewat Pengaturan (FR-UM-03).
class WhatsAppChangeTest extends TestCase
{
    use RefreshDatabase;

    private object $pengirim;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        $this->pengirim = new class implements OtpSender
        {
            public string $kode = '';

            public function kirim(string $nomor, string $kode): void
            {
                $this->kode = $kode;
            }
        };
        $this->app->instance(OtpSender::class, $this->pengirim);
    }

    private function pengguna(string $nomor = '6281200000001'): User
    {
        $user = User::factory()->seeker()->identityVerified()->create();
        $user->forceFill(['whatsapp_number' => $nomor])->save();

        return $user;
    }

    public function test_nomor_berganti_setelah_kode_benar(): void
    {
        $user = $this->pengguna();
        $this->actingAs($user)->post(route('settings.whatsapp.send'), ['nomor' => '0812-3456-7890'])->assertSessionHasNoErrors();
        $this->get(route('settings.show'))->assertOk()->assertSee('Kode 6 angka');

        $this->post(route('settings.whatsapp.confirm'), ['kode' => $this->pengirim->kode])->assertSessionHasNoErrors();

        $this->assertSame('6281234567890', $user->fresh()->whatsapp_number);
        $this->assertDatabaseHas('audit_logs', ['action' => 'user.whatsapp_changed']);
    }

    public function test_kode_salah_tidak_mengubah_nomor(): void
    {
        $user = $this->pengguna();
        $this->actingAs($user)->post(route('settings.whatsapp.send'), ['nomor' => '081234567890']);
        $salah = $this->pengirim->kode === '000000' ? '111111' : '000000';

        $this->post(route('settings.whatsapp.confirm'), ['kode' => $salah])->assertSessionHasErrors('whatsapp');

        $this->assertSame('6281200000001', $user->fresh()->whatsapp_number);
    }

    public function test_tanpa_meminta_kode_tidak_bisa_menyimpan_nomor(): void
    {
        $user = $this->pengguna();

        $this->actingAs($user)
            ->post(route('settings.whatsapp.confirm'), ['kode' => '123456', 'nomor' => '6281234567890'])
            ->assertSessionHasErrors('whatsapp');

        $this->assertSame('6281200000001', $user->fresh()->whatsapp_number);
    }

    public function test_nomor_milik_akun_lain_ditolak(): void
    {
        $this->pengguna('6281234567890');

        $this->actingAs($this->pengguna())
            ->post(route('settings.whatsapp.send'), ['nomor' => '081234567890'])
            ->assertSessionHasErrors('whatsapp');
    }

    public function test_yang_belum_terverifikasi_diarahkan_ke_verifikasi(): void
    {
        $this->actingAs(User::factory()->seeker()->create())
            ->post(route('settings.whatsapp.send'), ['nomor' => '081234567890'])
            ->assertRedirect(route('verifikasi.show'));
    }
}
