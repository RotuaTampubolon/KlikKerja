<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('users', 'contact_restricted_at')) {
            return;
        }

        Schema::table('users', function (Blueprint $table) {
            // Diisi Admin untuk membatasi akses kontak. Null = tidak dibatasi.
            $table->timestamp('contact_restricted_at')->nullable()->after('verification_status');
        });
    }

    public function down(): void
    {
        if (Schema::hasColumn('users', 'contact_restricted_at')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('contact_restricted_at');
            });
        }
    }
};