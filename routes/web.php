
<?php

use Illuminate\Support\Facades\Route;

// Route '/' bawaan Laravel dihapus: beranda kini ada di routes/web/publik.php.

// Route modul Akun (Anggota 1).
require __DIR__.'/web/akun.php';

// Route modul Verifikasi (Anggota 2).
require __DIR__.'/web/verifikasi.php';

// Route halaman publik (Anggota 2).
require __DIR__.'/web/publik.php';

// Route modul Lowongan dan Moderasi (Anggota 3).
require __DIR__.'/web/lowongan.php';

// Route modul Lamaran, Kontak, dan Notifikasi (Anggota 4).
require __DIR__.'/web/lamaran.php';
