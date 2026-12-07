<?php

namespace App\Policies;

use App\Models\InvoicePayment;
use App\Models\User;

class InvoicePaymentPolicy
{
    public function view(User $user, InvoicePayment $invoice): bool
    {
        return $invoice->user_id === $user->id
            || in_array($user->role, ['super_admin', 'bursary', 'management', 'admissions'], true);
    }

    public function verify(User $user, InvoicePayment $invoice): bool
    {
        return in_array($user->role, ['super_admin', 'bursary'], true);
    }
}
