<?php

use Illuminate\Support\Facades\Route;

// Route '/' bawaan Laravel dihapus: beranda kini ada di routes/web/publik.php.

require __DIR__.'/web/akun.php';        // milik Anggota 1
require __DIR__.'/web/verifikasi.php';  // milik Anggota 2
require __DIR__.'/web/publik.php';      // milik Anggota 2 (halaman publik)

// Route modul Lowongan dan Moderasi (Anggota 3).
require __DIR__.'/web/lowongan.php';

// Route modul Lamaran, Kontak, dan Notifikasi (Anggota 4).
require __DIR__.'/web/lamaran.php';