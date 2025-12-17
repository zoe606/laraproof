<?php

namespace App\Actions\Auth;

use App\Models\User;

readonly class LogoutAction
{
    /**
     * Revoke the current access token for the user.
     */
    public function execute(User $user): void
    {
        $user->currentAccessToken()->delete();
    }
}
