<?php

namespace App\Policies;

use App\Models\PostBulletin;
use App\Models\User;

class PostBulletinPolicy
{
    public function manage(User $user): bool
    {
        return in_array($user->role, ['super_admin', 'media_editor', 'management'], true);
    }

    public function delete(User $user, PostBulletin $post): bool
    {
        return in_array($user->role, ['super_admin', 'media_editor', 'management'], true);
    }
}
