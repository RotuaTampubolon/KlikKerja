<?php

use App\Http\Controllers\JobPostingController;
use App\Http\Controllers\RegionController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;

// API Wilayah bertingkat (Provinsi -> Kabupaten/Kota -> Kecamatan -> Desa/Kelurahan)
Route::get('/wilayah/{parent?}', [RegionController::class, 'index'])
    ->where('parent', '[0-9]+')
    ->name('regions.index');

// Modul 3: Lowongan
Route::middleware(['auth', 'not.blocked', 'role:employer', 'identity.verified'])->group(function () {
    Route::get('/lowongan-saya', [JobPostingController::class, 'index'])
        ->name('job-postings.index');

    Route::get('/lowongan-saya/buat', [JobPostingController::class, 'create'])
        ->name('job-postings.create');

    Route::post('/lowongan-saya/buat/pratinjau', [JobPostingController::class, 'preview'])
        ->name('job-postings.preview');

    Route::post('/lowongan-saya', [JobPostingController::class, 'store'])
        ->name('job-postings.store');

    Route::get('/lowongan-saya/{jobPosting}/edit', [JobPostingController::class, 'edit'])
        ->name('job-postings.edit');

    Route::put('/lowongan-saya/{jobPosting}', [JobPostingController::class, 'update'])
        ->name('job-postings.update');

    Route::patch('/lowongan-saya/{jobPosting}/tutup', [JobPostingController::class, 'close'])
        ->name('job-postings.close');
});

Route::get('/lowongan', [JobPostingController::class, 'publicIndex'])
    ->name('job-postings.public.index');

Route::get('/lowongan/{job:slug}', [JobPostingController::class, 'publicShow'])
    ->name('job-postings.public.show');

Route::middleware(['auth', 'not.blocked'])->post('/laporan', [ReportController::class, 'store'])
    ->name('reports.store');
