<?php

use App\Http\Controllers\JobPostingController;
use App\Http\Controllers\RegionController;
use App\Http\Controllers\EmployerProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// API Wilayah bertingkat (Provinsi -> Kabupaten/Kota -> Kecamatan -> Desa/Kelurahan)
Route::get('/wilayah/{parent?}', [RegionController::class, 'index'])
    ->where('parent', '[0-9]+')
    ->name('regions.index');

// Route modul Akun (Anggota 1).
require __DIR__.'/web/akun.php';

// Modul 3: Lowongan
Route::middleware(['auth', 'not.blocked', 'role:employer', 'identity.verified'])->group(function () {
    Route::get('/lowongan-saya', [JobPostingController::class, 'index'])
        ->name('job-postings.index');

    Route::get('/lowongan-saya/buat', [JobPostingController::class, 'create'])
        ->name('job-postings.create');

    Route::post('/lowongan-saya', [JobPostingController::class, 'store'])
        ->name('job-postings.store');

    Route::get('/lowongan-saya/{jobPosting}/edit', [JobPostingController::class, 'edit'])
        ->name('job-postings.edit');

    Route::put('/lowongan-saya/{jobPosting}', [JobPostingController::class, 'update'])
        ->name('job-postings.update');
});


// Profil Pemberi Kerja
Route::middleware(['auth', 'not.blocked', 'role.chosen', 'role:employer'])
    ->group(function () {
        Route::get('/profil', [EmployerProfileController::class, 'show'])
            ->name('profile.show');

        Route::put('/profil', [EmployerProfileController::class, 'update'])
            ->name('profile.update');
    });