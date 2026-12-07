<?php

namespace App\Policies;

use App\Models\SafeguardTicket;
use App\Models\User;

class SafeguardTicketPolicy
{
    public function viewAny(User $user): bool
    {
        return in_array($user->role, ['super_admin', 'safeguards', 'management'], true);
    }

    public function update(User $user, SafeguardTicket $ticket): bool
    {
        return in_array($user->role, ['super_admin', 'safeguards'], true);
    }
}
