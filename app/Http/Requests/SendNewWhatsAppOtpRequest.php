<?php

namespace App\Http\Requests;

// Aturan nomor sama dengan halaman verifikasi, hanya halaman kembalinya yang berbeda.
class SendNewWhatsAppOtpRequest extends SendOtpRequest
{
    protected $redirectRoute = 'settings.show';
}
