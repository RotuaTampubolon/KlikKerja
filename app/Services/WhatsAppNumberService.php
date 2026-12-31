<?php

namespace App\Services;

use App\Models\User;
use App\Support\PhoneNumber;

// Memeriksa apakah sebuah nomor WhatsApp boleh dipakai suatu akun.
class WhatsAppNumberService
{
    // Pesan SENGAJA umum: tidak menyebut "sudah terdaftar", supaya orang tidak bisa menebak-nebak
    // nomor siapa saja yang menjadi anggota KlikKerja (privasi).
    public const PESAN_DITOLAK = 'Nomor ini tidak dapat digunakan. Gunakan nomor WhatsApp lain.';

    // Mengembalikan nomor dalam bentuk baku (628...), atau null jika tidak boleh dipakai akun ini.
    public function yangBolehDipakai(User $user, string $nomorMentah): ?string
    {
        // Dibakukan dulu: yang dibandingkan harus nomor yang SAMA bentuknya.
        $nomor = PhoneNumber::normalize($nomorMentah);

        if ($nomor === null) {
            return null;
        }

        // Kolom users.whatsapp_number bersifat UNIQUE (satu nomor = satu akun).
        $dipakaiAkunLain = User::query()
            ->where('whatsapp_number', $nomor)
            ->where('id', '!=', $user->id)
            ->exists();

        return $dipakaiAkunLain ? null : $nomor;
    }
}
