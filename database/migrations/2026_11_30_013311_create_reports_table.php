<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reports', function (Blueprint $table) {
            $table->id();

            // Pengguna yang mengirim laporan
            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            // Target laporan: JobPosting atau User (profil)
            $table->morphs('reportable');

            // fraud, money_request, harassment, false_data,
            // child_labor, other
            $table->string('reason');

            $table->text('description')->nullable();

            // Prioritas laporan pekerja anak dapat dibuat high
            $table->string('priority')->default('normal');

            // pending, under_review, closed, dismissed
            $table->string('status')->default('pending');

            $table->timestamp('handled_at')->nullable();

            $table->timestamps();

            // Mencegah laporan ganda dari pengguna yang sama
            // terhadap target yang sama
            $table->unique(
                ['user_id', 'reportable_type', 'reportable_id'],
                'reports_user_target_unique'
            );

            $table->index(['status', 'priority']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reports');
    }
};