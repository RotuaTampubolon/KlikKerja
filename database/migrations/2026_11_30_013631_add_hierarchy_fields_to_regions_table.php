<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('regions', function (Blueprint $table) {
            $table->string('type')->default('regency')->after('slug');
            $table->unsignedBigInteger('parent_id')->nullable()->after('type');

            $table->foreign('parent_id')
                ->references('id')
                ->on('regions')
                ->restrictOnDelete();

            $table->index(['parent_id', 'type']);
        });
    }

    public function down(): void
    {
        Schema::table('regions', function (Blueprint $table) {
            $table->dropForeign(['parent_id']);
            $table->dropIndex(['parent_id', 'type']);
            $table->dropColumn(['parent_id', 'type']);
        });
    }
};
