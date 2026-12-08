<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('contents', function (Blueprint $table) {
            $table->id();

            // banner, faq, atau help_page. Pilihan tetap, nanti di-cast ke enum
            // di model (pola yang sama dengan role dan status lamaran).
            $table->string('type', 30);

            // Judul banner, pertanyaan FAQ, atau judul halaman bantuan.
            $table->string('title');

            // Isi atau jawaban. Nullable karena banner bisa hanya berjudul.
            $table->text('body')->nullable();

            // Admin bisa menyembunyikan konten tanpa menghapusnya.
            $table->boolean('is_published')->default(true);

            // Urutan tampil dalam satu jenis konten.
            $table->unsignedInteger('sort_order')->default(0);

            $table->timestamps();

            // Untuk query "ambil semua FAQ yang terbit, urut sort_order".
            $table->index(['type', 'is_published', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contents');
    }
};