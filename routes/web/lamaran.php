<?php

use App\Http\Controllers\ApplicantController;
use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\SupportTicketController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Route modul Lamaran, Kontak, dan Notifikasi (Anggota 4)
|--------------------------------------------------------------------------
| Route Admin (tiket, konten, batasi-kontak) tidak ditaruh di sini, tetapi
| di group Admin pada routes/web/akun.php agar memakai middleware admin yang sama.
*/

// ---------------------------------------------------------------------
// Tahap 2 sampai 4: lamaran, pelamar, dan kontak
// ---------------------------------------------------------------------
Route::middleware(['auth', 'role.chosen', 'not.blocked', 'identity.verified'])->group(function () {

    // Pencari Kerja
    Route::middleware('role:seeker')->group(function () {
        Route::post('/lowongan/{job:slug}/lamar', [ApplicationController::class, 'store'])->name('applications.store');
        Route::get('/lamaran', [ApplicationController::class, 'index'])->name('applications.index');
        Route::get('/lamaran/{application}', [ApplicationController::class, 'show'])->name('applications.show');
        Route::get('/lamaran/{application}/kontak', [ContactController::class, 'forSeeker'])->name('applications.contact');
    });

    // Pemberi Kerja
    Route::middleware('role:employer')->prefix('lowongan-saya/{job}/pelamar')->group(function () {
        Route::get('/', [ApplicantController::class, 'index'])->name('applicants.index');
        Route::patch('/{application}', [ApplicantController::class, 'update'])->name('applicants.update');
        Route::get('/{application}/kontak', [ContactController::class, 'forEmployer'])->name('applicants.contact');
    });
});

// ---------------------------------------------------------------------
// Tahap 5: notifikasi web
// Di luar grup identity.verified dan not.blocked: pengguna yang belum terverifikasi
// atau terkena sanksi tetap harus bisa membaca pemberitahuannya.
// ---------------------------------------------------------------------
Route::middleware(['auth', 'role.chosen'])->prefix('notifikasi')->name('notifications.')->group(function () {
    Route::get('/', [NotificationController::class, 'index'])->name('index');
    Route::get('/jumlah', [NotificationController::class, 'count'])->name('count');
    Route::post('/baca-semua', [NotificationController::class, 'markAllAsRead'])->name('read-all');
    Route::post('/{notification}/baca', [NotificationController::class, 'markAsRead'])->name('read');
});

// ---------------------------------------------------------------------
// Tahap 6: pusat bantuan dan tiket (sisi pengguna)
// Halaman bantuan boleh dibuka tamu; kirim dan lihat tiket butuh login.
// ---------------------------------------------------------------------
Route::get('/bantuan', [SupportTicketController::class, 'index'])->name('help.index');

Route::middleware(['auth', 'role.chosen'])->group(function () {
    Route::post('/bantuan/tiket', [SupportTicketController::class, 'store'])
        ->middleware('throttle:5,1') // maksimal 5 tiket per menit
        ->name('support-tickets.store');
    Route::get('/bantuan/tiket/{ticket}', [SupportTicketController::class, 'show'])
        ->name('support-tickets.show');
});