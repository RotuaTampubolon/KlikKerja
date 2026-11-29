
<?php

use App\Http\Controllers\JobPostingController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Modul 3: Lowongan
Route::get('/lowongan-saya', [JobPostingController::class, 'index'])
    ->name('job-postings.index');
