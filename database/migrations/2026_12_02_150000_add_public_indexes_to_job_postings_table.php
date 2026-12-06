<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('job_postings', function (Blueprint $table) {
            // Mempercepat listing lowongan publik aktif, tidak tersembunyi, urutan terbaru.
            $table->index(
                ['status', 'is_hidden', 'created_at'],
                'job_postings_public_listing_index'
            );

            // Mendukung pencarian judul lowongan.
            $table->index('title', 'job_postings_title_index');
        });
    }

    public function down(): void
    {
        Schema::table('job_postings', function (Blueprint $table) {
            $table->dropIndex('job_postings_public_listing_index');
            $table->dropIndex('job_postings_title_index');
        });
    }
};
