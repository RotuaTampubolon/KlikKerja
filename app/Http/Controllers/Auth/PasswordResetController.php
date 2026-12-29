<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\ResetPasswordRequest;
use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PasswordResetController extends Controller
{
    public function request(): View
    {
        return view('auth.lupa-kata-sandi');
    }

    // Jawabannya SAMA siapa pun emailnya (tidak membocorkan email terdaftar).
    public function send(Request $request): RedirectResponse
    {
        $request->merge(['email' => strtolower(trim((string) $request->input('email')))]);
        $request->validate(['email' => ['required', 'email']], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
        ]);

        Password::sendResetLink($request->only('email'));

        return redirect()->route('password.request')->with(
            'status',
            'Jika email itu terdaftar, kami mengirim tautan untuk membuat kata sandi baru. Tautan berlaku 60 menit.'
        );
    }

    public function edit(Request $request, string $token): View
    {
        return view('auth.atur-ulang-kata-sandi', ['token' => $token, 'email' => (string) $request->query('email')]);
    }

    public function update(ResetPasswordRequest $request): RedirectResponse
    {
        $hasil = Password::reset($request->validated(), function (User $user, string $sandi) {
            $user->forceFill([
                'password' => $sandi, // di-hash oleh cast 'hashed' pada model
                'remember_token' => Str::random(60),
                // Tautannya hanya ada di email itu, jadi pemilik emailnya sudah terbukti.
                'email_verified_at' => $user->email_verified_at ?? now(),
            ])->save();

            $this->keluarkanDariSemuaPerangkat($user);
            event(new PasswordReset($user));
        });

        if ($hasil !== Password::PASSWORD_RESET) {
            return back()->withInput($request->only('email'))
                ->withErrors(['email' => 'Tautan tidak berlaku atau sudah kedaluwarsa. Minta tautan baru.']);
        }

        return redirect()->route('login')->with('status', 'Kata sandi berhasil diganti. Silakan masuk.');
    }

    // Kalau akun sempat dipakai orang lain, mengganti kata sandi harus mengeluarkan orang itu.
    private function keluarkanDariSemuaPerangkat(User $user): void
    {
        $user->tokens()->delete();

        if (config('session.driver') === 'database') {
            DB::table(config('session.table'))->where('user_id', $user->id)->delete();
        }
    }
}
