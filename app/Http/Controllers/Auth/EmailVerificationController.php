<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Verified;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class EmailVerificationController extends Controller
{
    // Tujuan tautan di email. Middleware 'signed' di route memastikan tautan asli dan belum kedaluwarsa.
    public function verify(Request $request, int $id, string $hash): RedirectResponse
    {
        $user = User::findOrFail($id);

        // Hash harus cocok dengan email akun ini (mencegah tautan milik akun lain dipakai).
        abort_unless(hash_equals(sha1($user->getEmailForVerification()), $hash), 403);

        if (! $user->hasVerifiedEmail()) {
            $user->markEmailAsVerified();
            event(new Verified($user));
        }

        return redirect()->route('login')->with('status', 'Email berhasil diverifikasi. Silakan masuk.');
    }

    // Kirim ulang email verifikasi. Jawabannya SAMA siapa pun emailnya (tidak membocorkan email terdaftar).
    public function resend(Request $request): RedirectResponse
    {
        $request->validate(['email' => ['required', 'email']]);

        $user = User::where('email', strtolower(trim($request->string('email'))))->first();

        // Hanya akun berkata sandi yang belum terverifikasi. Akun Google sudah terverifikasi sejak dibuat.
        if ($user !== null && $user->email_verified_at === null && $user->password !== null) {
            $user->sendEmailVerificationNotification();
        }

        return redirect()->route('login')->with(
            'status',
            'Jika email itu terdaftar dan belum diverifikasi, kami sudah mengirim ulang emailnya.'
        );
    }
}