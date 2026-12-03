<?php

use App\Http\Controllers\Admin\AdminContentController;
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

// Tahap 7: konten Admin. Guard 'admin' terpisah, jadi blok ini HARUS berada di
// level paling luar, bukan di dalam grup pengguna di atas.
Route::prefix('admin')->name('admin.')->middleware(['auth:admin', 'role:admin'])->group(function () {
    Route::resource('konten', AdminContentController::class)
        ->parameters(['konten' => 'content'])
        ->names('contents')
        ->except(['show']);
});