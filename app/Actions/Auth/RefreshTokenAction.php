<?php

namespace App\Actions\Auth;

use App\Models\User;

class RefreshTokenAction
{
    public function execute(User $user, $currentToken): string
    {
        $currentToken->delete();
        return $user->createToken('auth_token')->plainTextToken;
    }
}
