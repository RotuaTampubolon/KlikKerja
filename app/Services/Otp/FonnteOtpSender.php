<?php

namespace App\Services\Otp;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use SensitiveParameter;

// Mengirim OTP ke WhatsApp lewat Fonnte (https://docs.fonnte.com).
class FonnteOtpSender implements OtpSender
{
    private const URL = 'https://api.fonnte.com/send';

    public function __construct(#[SensitiveParameter] private string $token)
    {
    }

    public function kirim(string $nomor, #[SensitiveParameter] string $kode): void
    {
        if ($this->token === '') {
            throw new OtpGagalTerkirimException('FONNTE_TOKEN belum diisi di .env.');
        }

        try {
            // Token dikirim langsung, tanpa awalan "Bearer".
            $respons = Http::withHeaders(['Authorization' => $this->token])
                ->asForm()
                ->timeout(15)
                ->post(self::URL, [
                    'target' => $nomor,
                    'message' => "Kode verifikasi KlikKerja Anda: {$kode}. Berlaku "
                        .OtpService::MASA_BERLAKU_MENIT.' menit. Jangan bagikan kode ini kepada siapa pun.',
                    'countryCode' => '62',
                ]);
        } catch (ConnectionException $e) {
            throw new OtpGagalTerkirimException('Tidak dapat terhubung ke Fonnte.', previous: $e);
        }

        // Fonnte menandai kegagalan di isi jawaban, bukan hanya di kode HTTP.
        $berhasil = $respons->json('status') ?? $respons->json('Status');

        if ($respons->failed() || $berhasil !== true) {
            throw new OtpGagalTerkirimException(
                'Fonnte menolak pengiriman: '.($respons->json('reason') ?? 'HTTP '.$respons->status())
            );
        }
    }
}
