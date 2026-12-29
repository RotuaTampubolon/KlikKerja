<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\RegisterRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class RegisterController extends Controller
{
    public function create(): View
    {
        return view('auth.daftar');
    }

    public function store(RegisterRequest $request): RedirectResponse
    {
        // Hanya name dan email yang diisi massal; role, google_id, dsb. tidak bisa diselipkan.
        $user = new User([
            'name' => $request->validated('name'),
            'email' => $request->validated('email'),
        ]);
        // Cast 'hashed' pada model otomatis meng-hash kata sandi saat disimpan.
        $user->password = $request->validated('password');
        $user->save();

        $user->sendEmailVerificationNotification();

        // Sengaja TIDAK login: akun baru dipakai setelah emailnya terbukti milik pendaftar.
        return redirect()->route('login')->with(
            'status',
            'Akun dibuat. Kami mengirim email verifikasi ke '.$user->email.'. Klik tautannya, lalu masuk.'
        );
    }
}