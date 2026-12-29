<?php

use App\Enums\JobType;
use App\Http\Controllers\Api\ApplicationController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\JobPostingController;
use App\Http\Controllers\RegionController;
use App\Models\Category;
use Illuminate\Support\Facades\Route;

// REST API v1. Dokumentasi: docs/API.md
Route::prefix('v1')->name('api.')->middleware('throttle:60,1,api')->group(function () {
    // Publik
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1,api-login')->name('login');
    Route::get('/jobs', [JobPostingController::class, 'index'])->name('jobs.index');
    Route::get('/jobs/{job:slug}', [JobPostingController::class, 'show'])->name('jobs.show');
    Route::get('/categories', fn () => ['data' => Category::orderBy('name')->get(['id', 'name', 'slug'])])->name('categories.index');
    Route::get('/job-types', fn () => ['data' => array_map(
        fn (JobType $jenis) => ['value' => $jenis->value, 'label' => $jenis->label()],
        JobType::cases()
    )])->name('job-types.index');
    Route::get('/regions/{parent?}', [RegionController::class, 'index'])->whereNumber('parent')->name('regions.index');

    // Perlu token
    Route::middleware(['auth:sanctum', 'not.blocked'])->group(function () {
        Route::get('/me', [AuthController::class, 'me'])->name('me');
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

        // Pemberi Kerja
        Route::middleware(['role:employer', 'identity.verified'])->prefix('my/jobs')->name('my.jobs.')->group(function () {
            Route::get('/', [JobPostingController::class, 'mine'])->name('index');
            Route::post('/', [JobPostingController::class, 'store'])->name('store');
            Route::put('/{jobPosting}', [JobPostingController::class, 'update'])->name('update');
            Route::patch('/{jobPosting}', [JobPostingController::class, 'update'])->name('patch');
            Route::post('/{jobPosting}/close', [JobPostingController::class, 'close'])->name('close');
            Route::delete('/{jobPosting}', [JobPostingController::class, 'destroy'])->name('destroy');
        });

        // Pencari Kerja
        Route::middleware(['role:seeker', 'identity.verified'])->name('applications.')->group(function () {
            Route::post('/jobs/{job:slug}/applications', [ApplicationController::class, 'store'])->name('store');
            Route::get('/applications', [ApplicationController::class, 'index'])->name('index');
            Route::get('/applications/{application}', [ApplicationController::class, 'show'])->name('show');
        });
    });
});
