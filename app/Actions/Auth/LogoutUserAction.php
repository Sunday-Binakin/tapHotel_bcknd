<?php

namespace App\Actions\Auth;

use App\Models\User;

class LogoutUserAction
{
    public function execute(User $user, $currentToken): void
    {
        $currentToken->delete();
    }
}
