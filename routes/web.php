
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SupportTicketController;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('auth')->group(function () {
    Route::get('/support-tickets', [SupportTicketController::class, 'index'])
        ->name('support-tickets.index');

    Route::get('/support-tickets/{supportTicket}', [SupportTicketController::class, 'show'])
        ->name('support-tickets.show');
});
