<?php

namespace Tests\Feature;

use App\Models\OtpRequest;
use App\Models\User;
use App\Services\Otp\FonnteOtpSender;
use App\Services\Otp\OtpGagalTerkirimException;
use App\Services\Otp\OtpSender;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

// Fonnte dipalsukan dengan Http::fake(), jadi test tidak memakai internet atau kuota.
class FonnteOtpSenderTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        Http::preventStrayRequests();
        config(['klikkerja.otp_driver' => 'fonnte', 'services.fonnte.token' => 'token-uji']);
    }

    public function test_mengirim_nomor_kode_dan_token_ke_fonnte(): void
    {
        Http::fake(['api.fonnte.com/*' => Http::response(['status' => true])]);

        $pengirim = app(OtpSender::class);
        $this->assertInstanceOf(FonnteOtpSender::class, $pengirim);
        $pengirim->kirim('6281234567890', '654321');

        Http::assertSent(fn (Request $r) => $r->url() === 'https://api.fonnte.com/send'
            && $r->hasHeader('Authorization', 'token-uji')
            && $r['target'] === '6281234567890'
            && str_contains($r['message'], '654321'));
    }

    public function test_status_false_dianggap_gagal_walau_http_200(): void
    {
        Http::fake(['api.fonnte.com/*' => Http::response(['Status' => false, 'reason' => 'token invalid'])]);

        $this->expectException(OtpGagalTerkirimException::class);
        $this->expectExceptionMessage('token invalid');

        app(OtpSender::class)->kirim('6281234567890', '654321');
    }

    public function test_token_kosong_ditolak_tanpa_menghubungi_fonnte(): void
    {
        config(['services.fonnte.token' => null]);
        $this->expectException(OtpGagalTerkirimException::class);

        app(OtpSender::class)->kirim('6281234567890', '654321');
    }

    public function test_pengguna_mendapat_pesan_ramah_dan_kuota_tidak_terpakai(): void
    {
        Http::fake(['api.fonnte.com/*' => Http::failedConnection()]);

        $this->actingAs(User::factory()->seeker()->create())
            ->post(route('verifikasi.otp.kirim'), ['nomor' => '081234567890'])
            ->assertRedirect(route('verifikasi.show'))
            ->assertSessionHasErrors(['otp' => OtpGagalTerkirimException::PESAN_PENGGUNA]);

        $this->assertSame(0, OtpRequest::count());
    }
}
