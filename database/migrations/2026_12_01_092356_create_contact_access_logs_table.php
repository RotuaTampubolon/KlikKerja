<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('contact_access_logs', function (Blueprint $table) {
            $table->id();

            // Lamaran yang menjadi dasar pembukaan kontak.
            $table->foreignId('application_id')
                ->constrained('applications')
                ->cascadeOnDelete();

            // Siapa yang membuka kontak. Null jika akunnya kelak dihapus,
            // supaya jejak audit tetap tersimpan.
            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            // created_at = waktu kontak dibuka.
            $table->timestamps();

            // Untuk menelusuri riwayat pembukaan kontak per lamaran.
            $table->index(['application_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contact_access_logs');
    }
};