<?php

namespace App\Http\Controllers;

use App\Enums\VerificationStatus;
use App\Http\Requests\WhatsAppNumberRequest;
use App\Services\AuditLogger;
use App\Services\WhatsAppNumberService;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;

// Mengganti nomor WhatsApp dari Pengaturan.
class WhatsAppChangeController extends Controller
{
    // POST /pengaturan/whatsapp
    public function update(WhatsAppNumberRequest $request, WhatsAppNumberService $layanan): RedirectResponse
    {
        $user = $request->user();

        // Nomor pertama disahkan lewat halaman Verifikasi (beserta KTP), bukan dari sini.
        if ($user->verification_status !== VerificationStatus::Verified) {
            return redirect()->route('verifikasi.show');
        }

        $nomor = $layanan->yangBolehDipakai($user, $request->validated('nomor'));

        if ($nomor === null) {
            return $this->ditolak();
        }

        try {
            DB::transaction(function () use ($user, $nomor) {
                $lama = $user->whatsapp_number;
                $user->forceFill(['whatsapp_number' => $nomor])->save();
                AuditLogger::log($user, 'user.whatsapp_changed', $user, ['dari' => $lama, 'ke' => $nomor]);
            });
        } catch (UniqueConstraintViolationException) {
            // Nomor keburu disahkan untuk akun lain di antara pemeriksaan dan penyimpanan.
            return $this->ditolak();
        }

        return redirect()->route('settings.show')->with('status', 'Nomor WhatsApp berhasil diganti.');
    }

    private function ditolak(): RedirectResponse
    {
        return redirect()->route('settings.show')->withErrors(['whatsapp' => WhatsAppNumberService::PESAN_DITOLAK]);
    }
}
