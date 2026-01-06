<?php

namespace App\Actions\Auth;

use App\Exceptions\Auth\InvalidCredentialsException;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class ChangePasswordAction
{
    public function execute(User $user, string $currentPassword, string $newPassword, $currentToken): void
    {
        if (!Hash::check($currentPassword, $user->password)) {
            throw new InvalidCredentialsException('Current password is incorrect');
        }

        $user->password = $newPassword;
        $user->save();

        // Revoke all tokens except current
        $user->tokens()->where('id', '!=', $currentToken->id)->delete();
    }
}
