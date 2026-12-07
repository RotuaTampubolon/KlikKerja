<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('job_moderations', function (Blueprint $table) {
            $table->id();

            // Lowongan yang dimoderasi
            $table->foreignId('job_posting_id')
                ->constrained('job_postings')
                ->cascadeOnDelete();

            // ID Admin. Foreign key akan diintegrasikan
            // setelah struktur tabel Admin tersedia.
            $table->unsignedBigInteger('admin_id');

            // hidden, restored, unpublished
            $table->string('action');

            // Alasan wajib untuk setiap tindakan moderasi
            $table->text('reason');

            // Data tambahan jika diperlukan
            $table->json('metadata')->nullable();

            $table->timestamps();

            $table->index(['admin_id', 'action']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('job_moderations');
    }
};