<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('job_postings', function (Blueprint $table) {
            $table->id();

            // Pemilik lowongan
            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            // Kategori dan wilayah pekerjaan
            $table->foreignId('category_id')
                ->constrained('categories')
                ->restrictOnDelete();

            $table->foreignId('region_id')
                ->constrained('regions')
                ->restrictOnDelete();

            // Informasi lowongan
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description');
            $table->text('requirements')->nullable();

            // Jumlah pekerja dan jenis pekerjaan
            $table->unsignedInteger('worker_count');
            $table->string('job_type');

            // Jadwal kerja
            $table->date('work_date');
            $table->time('start_time');
            $table->time('end_time');

            // Upah dan pembayaran
            $table->decimal('wage', 12, 2);
            $table->string('wage_unit');
            $table->string('payment_method');
            $table->string('payment_time');

            // Lokasi detail
            $table->text('location_detail');

            // Status dan moderasi
            $table->boolean('is_hidden')->default(false);
            $table->string('status')->default('active');

            // Index untuk pencarian dan filter
            $table->index(['category_id', 'region_id']);
            $table->index(['status', 'work_date']);
            $table->index('job_type');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('job_postings');
    }
};