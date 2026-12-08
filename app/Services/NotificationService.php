<?php

namespace App\Services;

use App\Enums\NotificationType;
use App\Models\Notification;
use App\Models\User;

class NotificationService
{
    // Mengirim satu notifikasi web ke satu pengguna.
    // Contoh pemanggilan dari modul lain:
    // NotificationService::send($employer, NotificationType::NewApplication,
    //     'Ada lamaran baru untuk lowongan Anda.', 'application', $application->id);
    //
    // $refType + $refId = objek terkait (misalnya 'application' + id-nya),
    // supaya notifikasi bisa mengarah ke halaman yang tepat.
    public static function send(
        User $to,
        NotificationType $type,
        string $message,
        string $refType,
        int $refId,
    ): Notification {
        return Notification::create([
            'user_id' => $to->id,
            'type' => $type,
            'message' => $message,
            'ref_type' => $refType,
            'ref_id' => $refId,
        ]);
    }
}