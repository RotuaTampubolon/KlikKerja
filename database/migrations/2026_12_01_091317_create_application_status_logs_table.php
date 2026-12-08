<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('application_status_logs', function (Blueprint $table) {
            $table->id();

            // Lamaran yang statusnya berubah.
            $table->foreignId('application_id')
                ->constrained('applications')
                ->cascadeOnDelete();

            // Status sebelum dan sesudah. from_status kosong (null) untuk
            // catatan pertama, yaitu saat lamaran baru dikirim.
            $table->string('from_status', 30)->nullable();
            $table->string('to_status', 30);

            // Siapa yang mengubah. Null jika akun pelakunya kelak dihapus,
            // supaya riwayat tetap tersimpan.
            $table->foreignId('changed_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamps();

            // Untuk query "riwayat satu lamaran, urut waktu".
            $table->index(['application_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('application_status_logs');
    }
};