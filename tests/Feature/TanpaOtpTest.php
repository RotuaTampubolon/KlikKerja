<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Verification;
use App\Services\Otp\OtpSender;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\Support\FakeOtpSender;
use Tests\TestCase;

// OTP_DRIVER=tanpa: nomor WhatsApp langsung tersimpan, tidak ada kode yang dikirim.
class TanpaOtpTest extends TestCase
{
    use RefreshDatabase;

    private FakeOtpSender $pengirim;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        config(['klikkerja.otp_driver' => 'tanpa']);
        $this->pengirim = new FakeOtpSender;
        $this->app->instance(OtpSender::class, $this->pengirim);
    }

    private function isiNomor(string $nomor)
    {
        return $this->post(route('verifikasi.otp.kirim'), ['nomor' => $nomor]);
    }

    public function test_isi_nomor_langsung_ke_unggah_dokumen_tanpa_kode(): void
    {
        Storage::fake('private');
        $user = User::factory()->seeker()->create();

        $this->actingAs($user)->get(route('verifikasi.show'))
            ->assertSee('Lengkapi nomor WhatsApp')
            ->assertSee('Lanjut')
            ->assertDontSee('kode 6 angka');

        $this->followingRedirects()->isiNomor('0812-3456-7890')
            ->assertSee('Unggah dokumen identitas')
            ->assertSee('6281234567890')
            ->assertDontSee('Kode verifikasi');
        $this->assertSame([], $this->pengirim->terkirim);

        $this->post(route('verifikasi.dokumen.store'), [
            'ktp' => UploadedFile::fake()->create('ktp.jpg', 100, 'image/jpeg'),
            'selfie' => UploadedFile::fake()->create('selfie.jpg', 100, 'image/jpeg'),
        ])->assertSessionHasNoErrors();
        $this->assertSame('6281234567890', Verification::sole()->phone_number);
    }

    public function test_nomor_yang_salah_ketik_bisa_diganti(): void
    {
        $this->actingAs(User::factory()->seeker()->create());
        $this->isiNomor('081234567890');

        $this->get(route('verifikasi.show'))->assertSee(route('verifikasi.show', ['ganti' => 1]));
        $this->get(route('verifikasi.show', ['ganti' => 1]))->assertSee('Lengkapi nomor WhatsApp');

        // Isian salah: formulir nomor dan pesannya tetap tampil, bukan halaman unggah.
        $this->followingRedirects()->isiNomor('021555')->assertSee('Lengkapi nomor WhatsApp');
        $this->followingRedirects()->isiNomor('081299998888')->assertSee('6281299998888')->assertDontSee('6281234567890');
    }

    public function test_nomor_milik_akun_lain_tetap_ditolak(): void
    {
        User::factory()->seeker()->create()->forceFill(['whatsapp_number' => '6281234567890'])->save();

        $this->actingAs(User::factory()->seeker()->create());
        $this->isiNomor('081234567890')->assertSessionHasErrors('otp');
        $this->assertDatabaseCount('otp_requests', 0);
    }

    public function test_ganti_nomor_di_pengaturan_langsung_tersimpan(): void
    {
        $user = User::factory()->seeker()->identityVerified()->create();
        $user->forceFill(['whatsapp_number' => '6281200000001'])->save();
        User::factory()->seeker()->create()->forceFill(['whatsapp_number' => '6281200000002'])->save();

        $this->actingAs($user)->get(route('settings.show'))->assertSee('Simpan nomor baru')->assertDontSee('Kirim kode');

        $this->post(route('settings.whatsapp.send'), ['nomor' => '081200000002'])->assertSessionHasErrors('whatsapp');
        $this->assertSame('6281200000001', $user->fresh()->whatsapp_number);

        $this->post(route('settings.whatsapp.send'), ['nomor' => '081234567890'])->assertSessionHasNoErrors();
        $this->assertSame('6281234567890', $user->fresh()->whatsapp_number);
        $this->assertDatabaseHas('audit_logs', ['action' => 'user.whatsapp_changed']);
        $this->assertSame([], $this->pengirim->terkirim);
    }
}
