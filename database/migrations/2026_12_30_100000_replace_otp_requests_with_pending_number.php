<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

// OTP WhatsApp tidak dipakai lagi. Nomor yang menunggu persetujuan Admin pindah ke tabel users.
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('pending_whatsapp_number', 20)->nullable()->after('whatsapp_number');
        });

        // Urut dari yang terlama, jadi nomor terakhir milik tiap pengguna yang tersimpan.
        DB::table('otp_requests')->whereNotNull('verified_at')->orderBy('id')->each(function ($otp) {
            DB::table('users')->where('id', $otp->user_id)->update(['pending_whatsapp_number' => $otp->phone_number]);
        });

        Schema::drop('otp_requests');
    }

    // Tabel lama dibuat lagi dalam keadaan kosong, supaya kode versi sebelumnya tetap bisa berjalan.
    public function down(): void
    {
        Schema::create('otp_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('phone_number', 20);
            $table->string('code_hash');
            $table->timestamp('expires_at');
            $table->unsignedTinyInteger('attempts')->default(0);
            $table->timestamp('verified_at')->nullable();
            $table->timestamps();
            $table->index(['user_id', 'created_at']);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('pending_whatsapp_number');
        });
    }
};
