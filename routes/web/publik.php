<?php

use Illuminate\Support\Facades\Route;

// Halaman publik (PRD 9): bisa dibuka siapa saja tanpa login. Isinya statis, jadi cukup Route::view:
// langsung menampilkan view tanpa controller.
// Nama route dipakai di tautan Blade, mis. route('cara-kerja').

Route::view('/', 'publik.beranda')->name('beranda');
Route::view('/cara-kerja', 'publik.cara-kerja')->name('cara-kerja');
Route::view('/syarat-ketentuan', 'publik.syarat-ketentuan')->name('syarat');
Route::view('/kebijakan-privasi', 'publik.kebijakan-privasi')->name('privasi');