<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Contracts\User as SocialiteUser;
use Laravel\Socialite\Facades\Socialite;
use Throwable;

class GoogleAuthController extends Controller
{
    // Langkah 1: kirim pengguna ke halaman login Google.
    // Socialite membuat URL Google lengkap (client_id, redirect_uri, scope)
    // dan menyimpan "state" (token acak) di sesi untuk mencegah pemalsuan callback.
    public function redirect(): RedirectResponse
    {
        return Socialite::driver('google')->redirect();
    }

    // Langkah 2: Google mengembalikan pengguna ke sini membawa "code".
    public function callback(Request $request): RedirectResponse
    {
        try {
            // Socialite memeriksa state, menukar code dengan data pengguna (lewat
            // client_secret), lalu mengembalikan objek berisi id, nama, email, foto.
            $google = Socialite::driver('google')->user();
        } catch (Throwable $e) {
            // Contoh penyebab: pengguna menekan "Batal" di Google, atau state tidak cocok.
            report($e); // dicatat ke storage/logs/laravel.log untuk debugging

            return redirect()->route('login')
                ->withErrors(['google' => 'Masuk dengan Google gagal. Silakan coba lagi.']);
        }

        $user = $this->resolveUser($google);

        if ($user === null) {
            return redirect()->route('login')
                ->withErrors(['google' => 'Email ini sudah terhubung dengan akun Google yang lain.']);
        }

        // PRD: akun yang diblokir atau masih disuspend tidak boleh masuk.
        // Cek SEBELUM Auth::login, supaya tidak pernah tercipta sesi login.
        $restriction = $user->currentRestriction();
        if ($restriction !== null) {
            return redirect()->route('login')
                ->withErrors(['google' => $restriction->blockedMessage()]);
        }

        Auth::login($user);
        // Ganti ID sesi setelah login (mencegah session fixation).
        $request->session()->regenerate();

        // Pengguna yang belum memilih peran (role NULL) harus memilihnya dulu.
        if ($user->role === null) {
            return redirect('/daftar/peran');
        }

        return redirect()->intended('/');
    }

    // Menentukan akun mana yang dipakai untuk data Google ini. Tiga kemungkinan,
    // dicek berurutan. Mengembalikan null bila ditolak.
    private function resolveUser(SocialiteUser $google): ?User
    {
        // 1. Pernah masuk dengan Google: pakai akun itu. Nama/foto tidak ditimpa,
        //    karena mungkin sudah diganti di Pengaturan.
        $user = User::where('google_id', $google->getId())->first();
        if ($user !== null) {
            return $user;
        }

        // 2. Email sudah dipakai akun lain (mis. daftar dengan kata sandi): tautkan,
        //    jangan buat akun ganda (email unik, akan error 500).
        $user = User::where('email', $google->getEmail())->first();
        if ($user !== null) {
            // Email yang sama tapi sudah terhubung ke akun Google LAIN: tolak,
            // jangan timpa google_id.
            if ($user->google_id !== null) {
                return null;
            }

            $attributes = [
                'google_id' => $google->getId(),
                'email_verified_at' => $user->email_verified_at ?? now(),
                'avatar_url' => $user->avatar_url ?? $google->getAvatar(),
            ];

            // Google baru saja membuktikan pemilik email ini. Kalau akun lama belum
            // memverifikasi emailnya, bisa jadi dibuat orang lain yang mengetik email
            // ini: buang kata sandinya supaya tidak bisa dipakai membajak akun.
            if ($user->email_verified_at === null) {
                $attributes['password'] = null;
            }

            // forceFill: email_verified_at dan password sengaja tidak bisa diisi massal.
            $user->forceFill($attributes)->save();

            return $user;
        }

        // 3. Pengguna baru. Email dari Google sudah terverifikasi oleh Google.
        $user = new User([
            'name' => $google->getName(),
            'email' => $google->getEmail(),
            'google_id' => $google->getId(),
            'avatar_url' => $google->getAvatar(),
        ]);
        $user->email_verified_at = now();
        $user->save();

        return $user;
    }
}
