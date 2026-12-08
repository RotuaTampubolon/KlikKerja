<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('applications', function (Blueprint $table) {
            $table->id();

            // Lowongan yang dilamar. Sementara TANPA foreign key karena tabel
            // job_postings (Anggota 3) belum ada di main. Constraint-nya
            // ditambahkan lewat migrasi terpisah setelah PR Doy di-merge.
            $table->unsignedBigInteger('job_id');

            // Profil Pencari Kerja yang melamar (tabel milik Anggota 1).
            $table->foreignId('seeker_profile_id')
                ->constrained('seeker_profiles')
                ->cascadeOnDelete();

            // sent, seen, accepted, rejected. Defaultnya 'sent' sesuai panduan.
            $table->string('status', 30)->default('sent');

            $table->timestamps();

            // Satu Pencari Kerja hanya boleh melamar satu lowongan satu kali.
            $table->unique(['job_id', 'seeker_profile_id']);

            // Untuk query "daftar pelamar per lowongan, difilter status".
            $table->index(['job_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('applications');
    }
};