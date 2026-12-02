<?php

namespace App\Policies;

use App\Models\Notification;
use App\Models\User;

class NotificationPolicy
{
    // Pengguna hanya boleh mengubah (menandai dibaca) notifikasi miliknya sendiri.
    public function update(User $user, Notification $notification): bool
    {
        return (int) $notification->user_id === (int) $user->id;
    }
}