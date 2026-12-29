<?php

namespace App\Http\Controllers;

use App\Enums\VerificationStatus;
use App\Http\Requests\SendNewWhatsAppOtpRequest;
use App\Models\User;
use App\Services\AuditLogger;
use App\Services\Otp\OtpDitolakException;
use App\Services\Otp\OtpGagalTerkirimException;
use App\Services\Otp\OtpService;
use Closure;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

// Mengganti nomor WhatsApp dari Pengaturan. Nomor baru wajib lolos OTP, kecuali OTP_DRIVER=tanpa.
class WhatsAppChangeController extends Controller
{
    private const SESI = 'pengaturan.nomor_baru';

    public function __construct(private OtpService $otp)
    {
    }

    // POST /pengaturan/whatsapp: kirim kode ke nomor baru.
    public function send(SendNewWhatsAppOtpRequest $request): RedirectResponse
    {
        $user = $request->user();

        // Nomor pertama disahkan lewat halaman Verifikasi (beserta KTP), bukan dari sini.
        if ($user->verification_status !== VerificationStatus::Verified) {
            return redirect()->route('verifikasi.show');
        }

        if (! OtpService::wajib()) {
            return $this->simpan($user, fn () => $this->otp->simpanTanpaKode($user, $request->validated('nomor'))->phone_number);
        }

        try {
            $permintaan = $this->otp->kirim($user, $request->validated('nomor'));
        } catch (OtpDitolakException $e) {
            return $this->gagal($e->getMessage());
        } catch (OtpGagalTerkirimException $e) {
            report($e);

            return $this->gagal(OtpGagalTerkirimException::PESAN_PENGGUNA);
        }

        $request->session()->put(self::SESI, $permintaan->phone_number);

        return redirect()->route('settings.show')->with('status', 'Kode telah dikirim ke nomor WhatsApp baru Anda.');
    }

    // POST /pengaturan/whatsapp/cek: periksa kode, lalu simpan nomor baru.
    public function confirm(Request $request): RedirectResponse
    {
        // Nomor diambil dari sesi, bukan dari form: hanya nomor yang barusan dikirimi kode yang bisa disimpan.
        $nomor = $request->session()->get(self::SESI);

        if ($nomor === null) {
            return $this->gagal('Minta kode untuk nomor baru terlebih dahulu.');
        }

        $data = $request->validate(['kode' => ['required', 'digits:6']], [
            'kode.required' => 'Kode verifikasi wajib diisi.',
            'kode.digits' => 'Kode verifikasi harus terdiri dari 6 angka.',
        ]);

        return $this->simpan($request->user(), fn () => $this->otp->cek($request->user(), $nomor, $data['kode'])->phone_number);
    }

    // $periksa mengembalikan nomor baku yang boleh disimpan, atau melempar OtpDitolakException.
    private function simpan(User $user, Closure $periksa): RedirectResponse
    {
        try {
            $nomor = $periksa();

            DB::transaction(function () use ($user, $nomor) {
                $lama = $user->whatsapp_number;
                $user->forceFill(['whatsapp_number' => $nomor])->save();
                AuditLogger::log($user, 'user.whatsapp_changed', $user, ['dari' => $lama, 'ke' => $nomor]);
            });
        } catch (OtpDitolakException $e) {
            return $this->gagal($e->getMessage());
        } catch (UniqueConstraintViolationException) {
            // Nomor keburu disahkan untuk akun lain sejak kode dikirim.
            session()->forget(self::SESI);

            return $this->gagal('Nomor ini tidak dapat digunakan. Gunakan nomor WhatsApp lain.');
        }

        session()->forget(self::SESI);

        return redirect()->route('settings.show')->with('status', 'Nomor WhatsApp berhasil diganti.');
    }

    private function gagal(string $pesan): RedirectResponse
    {
        return redirect()->route('settings.show')->withErrors(['whatsapp' => $pesan]);
    }
}
