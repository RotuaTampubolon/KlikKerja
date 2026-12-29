<?php

use App\Http\Controllers\AccountSettingsController;
use App\Http\Controllers\Admin\AccountDeletionController;
use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\AdminTwoFactorController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\Admin\AdminUserSanctionController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\JobModerationController;
use App\Http\Controllers\Auth\GoogleAuthController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\Auth\RoleSelectionController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\WhatsAppChangeController;
use App\Http\Controllers\WorkExperienceController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\EmailVerificationController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;

// Halaman masuk.
Route::view('/masuk', 'auth.masuk')
    ->middleware('guest')
    ->name('login');

    // Masuk dan daftar dengan email + kata sandi (selain Google).
Route::middleware('guest')->group(function () {
    Route::post('/masuk', [LoginController::class, 'store'])
        ->middleware('throttle:5,1')
        ->name('login.store');

    Route::get('/daftar', [RegisterController::class, 'create'])->name('register');
    Route::post('/daftar', [RegisterController::class, 'store'])
        ->middleware('throttle:5,1')
        ->name('register.store');

    // Lupa kata sandi. Nama 'password.reset' wajib: dipakai notifikasi bawaan Laravel untuk membuat tautan.
    Route::get('/lupa-kata-sandi', [PasswordResetController::class, 'request'])->name('password.request');
    Route::post('/lupa-kata-sandi', [PasswordResetController::class, 'send'])
        ->middleware('throttle:5,1')
        ->name('password.email');
    Route::get('/atur-ulang-kata-sandi/{token}', [PasswordResetController::class, 'edit'])->name('password.reset');
    Route::post('/atur-ulang-kata-sandi', [PasswordResetController::class, 'update'])
        ->middleware('throttle:5,1')
        ->name('password.update');
});

// Verifikasi email. Tautan bertanda tangan (signed) dari email, tidak perlu login.
// Nama 'verification.verify' wajib: dipakai notifikasi bawaan Laravel untuk membuat tautan.
Route::get('/email/verifikasi/{id}/{hash}', [EmailVerificationController::class, 'verify'])
    ->middleware(['signed', 'throttle:6,1'])
    ->name('verification.verify');

Route::post('/email/kirim-ulang', [EmailVerificationController::class, 'resend'])
    ->middleware('throttle:3,1')
    ->name('verification.send');

// Alur Google OAuth.
Route::get('/auth/google/redirect', [GoogleAuthController::class, 'redirect'])
    ->middleware('guest')
        ->name('auth.google.redirect');
        

Route::get('/auth/google/callback', [GoogleAuthController::class, 'callback'])
    ->name('auth.google.callback');

// Pemilihan peran dan logout.
Route::middleware('auth')->group(function () {
    Route::get('/daftar/peran', [RoleSelectionController::class, 'show'])->name('role.show');
    Route::post('/daftar/peran', [RoleSelectionController::class, 'store'])->name('role.store');
    Route::post('/keluar', LogoutController::class)->name('logout');
});

// Profil untuk semua pengguna yang sudah memilih peran.
Route::middleware(['auth', 'not.blocked', 'role.chosen'])->group(function () {
    Route::get('/profil', [ProfileController::class, 'show'])->name('profile.show');
    Route::put('/profil', [ProfileController::class, 'update'])->name('profile.update');
});

// Pengalaman kerja khusus Pencari Kerja.
Route::middleware(['auth', 'not.blocked', 'role.chosen', 'role:seeker'])->group(function () {
    Route::post('/profil/pengalaman', [WorkExperienceController::class, 'store'])
        ->name('experience.store');

    Route::put('/profil/pengalaman/{experience}', [WorkExperienceController::class, 'update'])
        ->can('update', 'experience')
        ->name('experience.update');

    Route::delete('/profil/pengalaman/{experience}', [WorkExperienceController::class, 'destroy'])
        ->can('delete', 'experience')
        ->name('experience.destroy');
});

// Area Admin.
Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest:admin')->group(function () {
        Route::get('/masuk', [AdminAuthController::class, 'create'])->name('login');
        Route::post('/masuk', [AdminAuthController::class, 'store'])
            ->middleware('throttle:5,1')
            ->name('login.store');

        Route::get('/masuk/2fa', [AdminTwoFactorController::class, 'create'])->name('2fa');
        Route::post('/masuk/2fa', [AdminTwoFactorController::class, 'store'])
            ->middleware('throttle:5,1')
            ->name('2fa.store');
    });

    Route::middleware(['auth:admin', 'role:admin'])->group(function () {
        Route::get('/', DashboardController::class)->name('dashboard');
        Route::post('/keluar', [AdminAuthController::class, 'destroy'])->name('logout');

        Route::get('/pengguna', [AdminUserController::class, 'index'])->name('users.index');
        Route::get('/pengguna/{user}', [AdminUserController::class, 'show'])->name('users.show');
        Route::delete('/pengguna/{user}', AccountDeletionController::class)->name('users.destroy');

        Route::post('/pengguna/{user}/peringatan', [AdminUserSanctionController::class, 'warn'])->name('users.warn');
        Route::post('/pengguna/{user}/suspend', [AdminUserSanctionController::class, 'suspend'])->name('users.suspend');
        Route::post('/pengguna/{user}/blokir', [AdminUserSanctionController::class, 'ban'])->name('users.ban');
        Route::post('/pengguna/{user}/pulihkan', [AdminUserSanctionController::class, 'restore'])->name('users.restore');

        Route::get('/laporan', [JobModerationController::class, 'reports'])->name('reports.index');
        Route::get('/laporan/{report}', [JobModerationController::class, 'report'])->name('reports.show');
        Route::post('/laporan/{report}/tutup', [JobModerationController::class, 'closeReport'])->name('reports.close');

        Route::get('/lowongan', [JobModerationController::class, 'index'])->name('job-postings.index');
        Route::get('/lowongan/{jobPosting}', [JobModerationController::class, 'show'])->name('job-postings.show');
        Route::post('/lowongan/{jobPosting}/sembunyikan', [JobModerationController::class, 'hide'])->name('job-postings.hide');
        Route::post('/lowongan/{jobPosting}/pulihkan', [JobModerationController::class, 'restore'])->name('job-postings.restore');
        Route::post('/lowongan/{jobPosting}/hapus-publikasi', [JobModerationController::class, 'unpublish'])->name('job-postings.unpublish');

        Route::get('/moderasi', [JobModerationController::class, 'history'])->name('moderations.index');
    });
});

// Pengaturan akun untuk semua peran yang sudah memilih peran.
Route::middleware(['auth', 'not.blocked', 'role.chosen'])->group(function () {
    Route::get('/pengaturan', [AccountSettingsController::class, 'show'])->name('settings.show');
    Route::put('/pengaturan', [AccountSettingsController::class, 'update'])->name('settings.update');

    // Ganti nomor WhatsApp: kirim kode ke nomor baru, lalu periksa kodenya.
    Route::post('/pengaturan/whatsapp', [WhatsAppChangeController::class, 'send'])
        ->middleware('throttle:10,1')
        ->name('settings.whatsapp.send');
    Route::post('/pengaturan/whatsapp/cek', [WhatsAppChangeController::class, 'confirm'])
        ->middleware('throttle:10,1')
        ->name('settings.whatsapp.confirm');

    Route::post('/pengaturan/hapus-akun', [AccountSettingsController::class, 'requestDeletion'])
        ->middleware('throttle:5,1')
        ->name('settings.delete');
    Route::delete('/pengaturan/hapus-akun', [AccountSettingsController::class, 'cancelDeletion'])
        ->name('settings.delete.cancel');
});
