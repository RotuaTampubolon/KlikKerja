<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('job_moderations', function (Blueprint $table) {
            // Menjaga riwayat moderasi tetap valid terhadap tabel admins.
            $table->foreign('admin_id')
                ->references('id')
                ->on('admins')
                ->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('job_moderations', function (Blueprint $table) {
            $table->dropForeign(['admin_id']);
        });
    }
};
