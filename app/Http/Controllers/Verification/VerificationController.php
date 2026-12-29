<?php

namespace App\Http\Controllers\Verification;

use App\Enums\VerificationStatus;
use App\Http\Controllers\Controller;
use App\Services\Otp\OtpService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use App\Models\Verification;

// Halaman verifikasi identitas. Tahap 3 akan menambahkan unggah dokumen di controller ini.
class VerificationController extends Controller
{
    public function show(Request $request, OtpService $otp): View|RedirectResponse
    {
        $user = $request->user();

        // Yang sudah terverifikasi tidak punya urusan di sini.
        if ($user->verification_status === VerificationStatus::Verified) {
            return redirect('/');
        }

        // Tautan "Gunakan nomor lain": lupakan nomor yang sedang menunggu kode.
        if ($request->boolean('ganti')) {
            $request->session()->forget('verifikasi.nomor');
        }

        // Tanpa OTP, nomor yang salah ketik bisa diisi ulang. Kalau isiannya ditolak, formulirnya tetap tampil.
        $pakaiOtp = OtpService::wajib();
        $isiUlangNomor = ! $pakaiOtp
            && ($request->boolean('ganti') || $request->session()->get('errors')?->hasAny(['nomor', 'otp']));

        return view('verifikasi.show', [
            'pakaiOtp' => $pakaiOtp,
            // Dokumen sudah dikirim dan menunggu Admin (diisi Tahap 3): form OTP tidak ditampilkan.
            'sedangDiperiksa' => $user->verification_status === VerificationStatus::Pending,
            // Nomor yang kodenya sedang ditunggu (disimpan di session saat kode dikirim).
            'nomorAktif' => $pakaiOtp ? $request->session()->get('verifikasi.nomor') : null,
            // Nomor yang SUDAH lolos OTP, atau null.
            'nomorTerverifikasi' => $isiUlangNomor ? null : $otp->nomorTerverifikasi($user),
            // Alasan penolakan terakhir, hanya jika akun sedang berstatus Ditolak (supaya pengguna tahu apa yang harus diperbaiki).
            'alasanPenolakan' => $user->verification_status === VerificationStatus::Rejected
                ? Verification::query()
                ->where('user_id', $user->id)
                ->where('status', VerificationStatus::Rejected->value)
                ->orderByDesc('id')
                ->value('rejected_reason')
                : null,
        ]);
    }
}
