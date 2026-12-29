<?php

namespace App\Services\Otp;

use RuntimeException;

// Penyedia WhatsApp gagal mengirim. Berbeda dari OtpDitolakException (melanggar aturan):
// di sini pengguna tidak salah, jadi cukup diminta mencoba lagi.
class OtpGagalTerkirimException extends RuntimeException
{
    public const PESAN_PENGGUNA = 'Kode belum bisa dikirim ke WhatsApp. Coba lagi beberapa saat lagi.';
}
