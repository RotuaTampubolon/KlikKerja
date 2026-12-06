<?php

use App\Http\Controllers\Admin\AdminContentController;
use App\Http\Controllers\Admin\AdminTicketController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\SupportTicketController;
use Illuminate\Support\Facades\Route;

// Tahap 5: notifikasi web. Di luar grup identity.verified dan not.blocked supaya
// pengguna yang belum terverifikasi atau terkena sanksi tetap bisa membaca pemberitahuannya.
Route::middleware(['auth', 'role.chosen'])->prefix('notifikasi')->name('notifications.')->group(function () {
    Route::get('/', [NotificationController::class, 'index'])->name('index');
    Route::get('/jumlah', [NotificationController::class, 'count'])->name('count');
    Route::post('/baca-semua', [NotificationController::class, 'markAllAsRead'])->name('read-all');
    Route::post('/{notification}/baca', [NotificationController::class, 'markAsRead'])->name('read');
});

// Tahap 6: pusat bantuan dan tiket. Halaman bantuan boleh dibuka tamu.
Route::get('/bantuan', [SupportTicketController::class, 'index'])->name('help.index');

Route::middleware(['auth', 'role.chosen'])->group(function () {
    Route::post('/bantuan/tiket', [SupportTicketController::class, 'store'])
        ->middleware('throttle:5,1') // maksimal 5 tiket per menit
        ->name('support-tickets.store');
    Route::get('/bantuan/tiket/{ticket}', [SupportTicketController::class, 'show'])
        ->name('support-tickets.show');
});

// Tahap 6 dan 7: area Admin. Guard 'admin' terpisah, jadi blok ini HARUS berada di
// level paling luar, bukan di dalam grup pengguna di atas.
Route::prefix('admin')->name('admin.')->middleware(['auth:admin', 'role:admin'])->group(function () {
    // Tahap 7: konten Admin.
    Route::resource('konten', AdminContentController::class)
        ->parameters(['konten' => 'content'])
        ->names('contents')
        ->except(['show']);

    // Tahap 6: tiket bantuan.
    Route::get('tiket', [AdminTicketController::class, 'index'])->name('tickets.index');
    Route::get('tiket/{ticket}', [AdminTicketController::class, 'show'])->name('tickets.show');
    Route::patch('tiket/{ticket}', [AdminTicketController::class, 'update'])->name('tickets.update');
});
// Tahap 2: melamar pekerjaan. Hanya Pencari Kerja terverifikasi.
Route::middleware(['auth', 'role.chosen', 'not.blocked', 'identity.verified', 'role:seeker'])->group(function () {
    Route::post('/lowongan/{job:slug}/lamar', [\App\Http\Controllers\ApplicationController::class, 'store'])->name('applications.store');
    Route::get('/lamaran', [\App\Http\Controllers\ApplicationController::class, 'index'])->name('applications.index');
    Route::get('/lamaran/{application}', [\App\Http\Controllers\ApplicationController::class, 'show'])->name('applications.show');
});