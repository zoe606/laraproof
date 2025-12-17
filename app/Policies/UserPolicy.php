<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    /**
     * Determine whether the current user can edit the target user.
     *
     * Rules:
     * - Administrator: Can edit any user
     * - Manager: Can only edit users with the 'user' role
     * - User: Can only edit themselves
     */
    public function edit(User $currentUser, User $targetUser): bool
    {
        if ($currentUser->isAdministrator()) {
            return true;
        }

        if ($currentUser->isManager()) {
            return $targetUser->isUser();
        }

        return $currentUser->id === $targetUser->id;
    }
}
