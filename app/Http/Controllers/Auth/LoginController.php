<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function store(LoginRequest $request): RedirectResponse
    {
        $credentials = $request->only('email', 'password');

        // validate() hanya memeriksa, tidak membuat sesi. Pesan sengaja SAMA untuk email yang
        // tidak ada, kata sandi salah, dan akun Google tanpa kata sandi (tidak membocorkan email terdaftar).
        if (! Auth::guard('web')->validate($credentials)) {
            return $this->fail($request, 'Email atau kata sandi salah.');
        }

        $user = User::where('email', $credentials['email'])->firstOrFail();

        if ($user->email_verified_at === null) {
            return $this->fail($request, 'Email belum diverifikasi. Periksa kotak masuk Anda, atau kirim ulang email verifikasi.')
                ->with('unverified', true);
        }

        // PRD: akun diblokir atau masih disuspend tidak boleh masuk. Cek SEBELUM membuat sesi.
        $restriction = $user->currentRestriction();
        if ($restriction !== null) {
            return $this->fail($request, $restriction->blockedMessage());
        }

        Auth::guard('web')->login($user);
        // Ganti ID sesi setelah login (mencegah session fixation).
        $request->session()->regenerate();

        if ($user->role === null) {
            return redirect('/daftar/peran');
        }

        return redirect()->intended('/');
    }

    private function fail(LoginRequest $request, string $message): RedirectResponse
    {
        return back()->withInput($request->only('email'))->withErrors(['email' => $message]);
    }
}
