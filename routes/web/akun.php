<?php

use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\AdminTwoFactorController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\Admin\AdminUserSanctionController;
use App\Http\Controllers\Admin\JobModerationController;
use App\Http\Controllers\Auth\GoogleAuthController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\Auth\RoleSelectionController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\WorkExperienceController;
<<<<<<< HEAD
use App\Http\Controllers\AccountSettingsController;
=======
use Illuminate\Support\Facades\Route;
>>>>>>> origin/feature/job-postings

// Halaman masuk. Nama 'login' WAJIB: middleware auth bawaan Laravel
// mengarahkan tamu ke route bernama 'login'.
Route::view('/masuk', 'auth.masuk')->name('login');

// Alur Google OAuth.
Route::get('/auth/google/redirect', [GoogleAuthController::class, 'redirect'])
    ->name('auth.google.redirect');
Route::get('/auth/google/callback', [GoogleAuthController::class, 'callback'])
    ->name('auth.google.callback');

// Hanya pengguna yang sudah login (middleware 'auth') yang boleh memilih peran.
// Tamu otomatis diarahkan ke route bernama 'login' (/masuk).
Route::middleware('auth')->group(function () {
    Route::get('/daftar/peran', [RoleSelectionController::class, 'show'])->name('role.show');
    Route::post('/daftar/peran', [RoleSelectionController::class, 'store'])->name('role.store');
    Route::post('/keluar', LogoutController::class)->name('logout');
});

Route::middleware(['auth', 'not.blocked', 'role:seeker'])->group(function () {
    Route::get('/profil', [ProfileController::class, 'show'])->name('profile.show');
    Route::put('/profil', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profil/pengalaman', [WorkExperienceController::class, 'store'])
        ->name('experience.store');
    Route::put('/profil/pengalaman/{experience}', [WorkExperienceController::class, 'update'])
        ->can('update', 'experience')
        ->name('experience.update');
    Route::delete('/profil/pengalaman/{experience}', [WorkExperienceController::class, 'destroy'])
        ->can('delete', 'experience')
        ->name('experience.destroy');
});

// Area Admin: URL berawalan /admin, nama route berawalan admin.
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

        Route::post('/pengguna/{user}/peringatan', [AdminUserSanctionController::class, 'warn'])->name('users.warn');
        Route::post('/pengguna/{user}/suspend', [AdminUserSanctionController::class, 'suspend'])->name('users.suspend');
        Route::post('/pengguna/{user}/blokir', [AdminUserSanctionController::class, 'ban'])->name('users.ban');
        Route::post('/pengguna/{user}/pulihkan', [AdminUserSanctionController::class, 'restore'])->name('users.restore');

        Route::get('/laporan', [JobModerationController::class, 'reports'])->name('reports.index');
        Route::get('/laporan/{report}', [JobModerationController::class, 'report'])->name('reports.show');
        Route::post('/laporan/{report}/tutup', [JobModerationController::class, 'closeReport'])->name('reports.close');
        Route::post('/lowongan/{jobPosting}/sembunyikan', [JobModerationController::class, 'hide'])->name('job-postings.hide');
        Route::post('/lowongan/{jobPosting}/pulihkan', [JobModerationController::class, 'restore'])->name('job-postings.restore');
        Route::post('/lowongan/{jobPosting}/hapus-publikasi', [JobModerationController::class, 'unpublish'])->name('job-postings.unpublish');
        Route::get('/moderasi', [JobModerationController::class, 'history'])->name('moderations.index');
    });
});

// /profil untuk semua peran yang sudah memilih. ProfileController memilah isinya.
Route::middleware(['auth', 'not.blocked', 'role.chosen'])->group(function () {
    Route::get('/profil', [ProfileController::class, 'show'])->name('profile.show');
    Route::put('/profil', [ProfileController::class, 'update'])->name('profile.update');
});

        // Pengalaman kerja: tetap hanya Pencari Kerja.
        Route::middleware(['auth', 'not.blocked', 'role.chosen', 'role:seeker'])->group(function () {
            // ... tiga route /profil/pengalaman yang sudah ada, tidak berubah ...
 });

        // Pengaturan akun: semua peran yang sudah memilih peran.
        Route::middleware(['auth', 'not.blocked', 'role.chosen'])->group(function () {
            Route::get('/pengaturan', [AccountSettingsController::class, 'show'])->name('settings.show');
            Route::put('/pengaturan', [AccountSettingsController::class, 'update'])->name('settings.update');
            // throttle: tindakan serius, batasi percobaan beruntun.
            Route::post('/pengaturan/hapus-akun', [AccountSettingsController::class, 'requestDeletion'])
                ->middleware('throttle:5,1')
                ->name('settings.delete');
});
// Pengalaman kerja tetap khusus Pencari Kerja.
Route::middleware(['auth', 'not.blocked', 'role.chosen', 'role:seeker'])->group(function () {
    // route /profil/pengalaman (store, update, destroy)
<<<<<<< HEAD
});
=======
});
>>>>>>> origin/feature/job-postings
