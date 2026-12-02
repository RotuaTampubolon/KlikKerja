<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SupportTicketController;

Route::get('/', function () {
    return view('welcome');
});

// Route modul Akun (Anggota 1). Setiap anggota punya file sendiri di routes/web/.
require __DIR__.'/web/akun.php';
require __DIR__.'/web/lamaran.php';

// Route modul Lamaran, Kontak, dan Notifikasi (Anggota 4).
require __DIR__.'/web/lamaran.php';

// Sementara: route tiket dari draf awal Anggota 4. Akan dipindah ke
// routes/web/lamaran.php dan disesuaikan dengan endpoint panduan di Tahap 6.
Route::middleware('auth')->group(function () {
    Route::get('/support-tickets', [SupportTicketController::class, 'index'])
        ->name('support-tickets.index');

    Route::get('/support-tickets/{supportTicket}', [SupportTicketController::class, 'show'])
        ->name('support-tickets.show');
});