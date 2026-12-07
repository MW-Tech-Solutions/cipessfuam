<?php

namespace App\Policies;

use App\Models\Application;
use App\Models\User;

class ApplicationPolicy
{
    public function view(User $user, Application $application): bool
    {
        if (in_array($user->role, ['super_admin', 'management', 'admissions', 'bursary'], true)) {
            return true;
        }

        if ($user->role === 'unit_coordinator' && $user->unit_id === $application->unit_id) {
            return true;
        }

        return $application->user_id === $user->id;
    }

    public function update(User $user, Application $application): bool
    {
        if ($user->role === 'super_admin') {
            return true;
        }

        return $application->user_id === $user->id
            && in_array($application->status, ['draft', 'queried'], true);
    }

    public function review(User $user, Application $application): bool
    {
        if (in_array($user->role, ['super_admin', 'admissions', 'management'], true)) {
            return true;
        }

        return $user->role === 'unit_coordinator' && $user->unit_id === $application->unit_id;
    }

    public function admit(User $user, Application $application): bool
    {
        return in_array($user->role, ['super_admin', 'admissions', 'management'], true);
    }
}
