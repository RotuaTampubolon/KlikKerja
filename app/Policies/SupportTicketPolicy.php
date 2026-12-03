<?php

namespace App\Policies;

use App\Models\SupportTicket;
use App\Models\User;

class SupportTicketPolicy
{
    // Pengguna hanya boleh melihat tiketnya sendiri.
    public function view(User $user, SupportTicket $ticket): bool
    {
        return $ticket->user_id === $user->id;
    }
}