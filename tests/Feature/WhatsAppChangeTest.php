<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

// Ganti nomor WhatsApp lewat Pengaturan (FR-UM-03).
class WhatsAppChangeTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    private function pengguna(string $nomor = '6281200000001'): User
    {
        $user = User::factory()->seeker()->identityVerified()->create();
        $user->forceFill(['whatsapp_number' => $nomor])->save();

        return $user;
    }

    public function test_nomor_baru_langsung_tersimpan_dan_tercatat(): void
    {
        $user = $this->pengguna();
        $this->actingAs($user)->get(route('settings.show'))->assertSee('Simpan nomor baru');

        $this->post(route('settings.whatsapp.update'), ['nomor' => '0812-3456-7890'])
            ->assertRedirectToRoute('settings.show')
            ->assertSessionHasNoErrors();

        $this->assertSame('6281234567890', $user->fresh()->whatsapp_number);
        $this->assertDatabaseHas('audit_logs', ['action' => 'user.whatsapp_changed']);
    }

    public function test_nomor_tidak_valid_ditolak_dan_kembali_ke_pengaturan(): void
    {
        $user = $this->pengguna();

        $this->actingAs($user)->post(route('settings.whatsapp.update'), ['nomor' => '021555123'])
            ->assertRedirectToRoute('settings.show')
            ->assertSessionHasErrors('nomor');

        $this->assertSame('6281200000001', $user->fresh()->whatsapp_number);
    }

    public function test_nomor_milik_akun_lain_ditolak(): void
    {
        $this->pengguna('6281234567890');
        $user = $this->pengguna();

        $this->actingAs($user)
            ->post(route('settings.whatsapp.update'), ['nomor' => '081234567890'])
            ->assertSessionHasErrors('whatsapp');

        $this->assertSame('6281200000001', $user->fresh()->whatsapp_number);
    }

    public function test_yang_belum_terverifikasi_diarahkan_ke_verifikasi(): void
    {
        $this->actingAs(User::factory()->seeker()->create())
            ->post(route('settings.whatsapp.update'), ['nomor' => '081234567890'])
            ->assertRedirect(route('verifikasi.show'));
    }
}
