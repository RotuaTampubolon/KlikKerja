<?php

use App\Http\Controllers\Admin\AdminContentController;
use App\Http\Controllers\Admin\AdminTicketController;
use App\Http\Controllers\Admin\AdminContactRestrictionController;
use App\Http\Controllers\ApplicantController;
use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\SupportTicketController;
use Illuminate\Support\Facades\Route;

// Notifikasi
Route::middleware(['auth', 'not.blocked', 'role.chosen'])
    ->prefix('notifikasi')
    ->name('notifications.')
    ->group(function () {
        Route::get('/', [NotificationController::class, 'index'])->name('index');
        Route::get('/jumlah', [NotificationController::class, 'count'])->name('count');
        Route::post('/baca-semua', [NotificationController::class, 'markAllAsRead'])->name('read-all');
        Route::post('/{notification}/baca', [NotificationController::class, 'markAsRead'])->name('read');
    });

// Pusat bantuan
Route::get('/bantuan', [SupportTicketController::class, 'index'])->name('help.index');

Route::middleware(['auth', 'not.blocked', 'role.chosen'])->group(function () {
    Route::post('/bantuan/tiket', [SupportTicketController::class, 'store'])
        ->middleware('throttle:5,1')
        ->name('support-tickets.store');

    Route::get('/bantuan/tiket/{ticket}', [SupportTicketController::class, 'show'])
        ->name('support-tickets.show');
});

// Lamaran oleh pencari kerja
Route::middleware([
    'auth', 'role.chosen', 'not.blocked', 'identity.verified', 'role:seeker'
])->group(function () {
    Route::post('/lowongan/{job:slug}/lamar', [ApplicationController::class, 'store'])
        ->name('applications.store');

    Route::get('/lamaran', [ApplicationController::class, 'index'])
        ->name('applications.index');

    Route::get('/lamaran/{application}', [ApplicationController::class, 'show'])
        ->name('applications.show');

    Route::get('/lamaran/{application}/kontak', [ContactController::class, 'forSeeker'])
        ->name('applications.contact.seeker');
});

// Daftar pelamar dan pengelolaan status oleh pemberi kerja
Route::middleware([
    'auth', 'role.chosen', 'not.blocked', 'identity.verified', 'role:employer'
])->group(function () {
    Route::get('/lowongan-saya/{job}/pelamar', [ApplicantController::class, 'index'])
        ->name('applicants.index');

    Route::patch('/lowongan-saya/{job}/pelamar/{application}', [ApplicantController::class, 'update'])
        ->name('applicants.update');

    Route::get('/lowongan-saya/{job}/pelamar/{application}/kontak', [ContactController::class, 'forEmployer'])
        ->name('applications.contact.employer');
});

// Area Admin
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth:admin', 'role:admin'])
    ->group(function () {
        // Konten Admin
        Route::resource('konten', AdminContentController::class)
            ->parameters(['konten' => 'content'])
            ->names('contents')
            ->except(['show']);

        // Tiket bantuan
        Route::get('tiket', [AdminTicketController::class, 'index'])->name('tickets.index');
        Route::get('tiket/{ticket}', [AdminTicketController::class, 'show'])->name('tickets.show');
        Route::patch('tiket/{ticket}', [AdminTicketController::class, 'update'])->name('tickets.update');

        // Pembatasan akses kontak
        Route::post('pengguna/{user}/batasi-kontak', AdminContactRestrictionController::class)
            ->name('users.contact-restriction');
    });
