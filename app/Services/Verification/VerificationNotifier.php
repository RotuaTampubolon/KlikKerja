<?php

namespace App\Services\Verification;

use App\Models\User;
use App\Models\Verification;

// "Kontrak" pengiriman pemberitahuan hasil verifikasi kepada pengguna.
// AdminVerificationService hanya mengenal interface ini, jadi salurannya bisa diganti tanpa mengubahnya.
interface VerificationNotifier
{
    // $pesan sudah disusun oleh AdminVerificationService, tugas notifier hanya MENGANTARKANNYA.
    public function kirimHasil(User $user, Verification $verification, string $pesan): void;
}