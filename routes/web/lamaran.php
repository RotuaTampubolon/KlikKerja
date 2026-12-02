<?php

use App\Http\Controllers\NotificationController;
use Illuminate\Support\Facades\Route;

// Tahap 5: notifikasi web. Di luar grup identity.verified dan not.blocked supaya
// pengguna yang belum terverifikasi atau terkena sanksi tetap bisa membaca pemberitahuannya.
Route::middleware(['auth', 'role.chosen'])->prefix('notifikasi')->name('notifications.')->group(function () {
    Route::get('/', [NotificationController::class, 'index'])->name('index');
    Route::get('/jumlah', [NotificationController::class, 'count'])->name('count');
    Route::post('/baca-semua', [NotificationController::class, 'markAllAsRead'])->name('read-all');
    Route::post('/{notification}/baca', [NotificationController::class, 'markAsRead'])->name('read');
});