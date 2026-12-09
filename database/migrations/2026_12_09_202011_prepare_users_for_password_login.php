<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Akun yang masuk lewat Google tidak punya kata sandi, jadi kolom ini harus boleh kosong.
        // Aman dijalankan walau kolom sudah nullable.
        Schema::table('users', function (Blueprint $table) {
            $table->string('password')->nullable()->change();
        });

        // Google sudah memverifikasi email penggunanya. Tanpa ini, akun Google lama dianggap
        // "belum terverifikasi" begitu middleware verified dipakai.
        DB::table('users')
            ->whereNotNull('google_id')
            ->whereNull('email_verified_at')
            ->update(['email_verified_at' => now()]);
    }

    public function down(): void
    {
        // Sengaja kosong: mengembalikan kolom menjadi NOT NULL akan gagal bila ada akun Google
        // tanpa kata sandi, dan data yang sudah terverifikasi tidak perlu dibatalkan.
    }
};