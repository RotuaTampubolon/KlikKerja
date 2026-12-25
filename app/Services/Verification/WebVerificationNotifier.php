<?php

namespace App\Services\Verification;

use App\Enums\NotificationType;
use App\Models\User;
use App\Models\Verification;
use App\Services\NotificationService;

// Mengantarkan hasil verifikasi ke halaman Notifikasi pengguna.
class WebVerificationNotifier implements VerificationNotifier
{
    public function kirimHasil(User $user, Verification $verification, string $pesan): void
    {
        NotificationService::send($user, NotificationType::VerificationResult, $pesan, 'verification', $verification->id);
    }
}
