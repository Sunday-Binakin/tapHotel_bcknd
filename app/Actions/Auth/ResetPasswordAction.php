<?php

namespace App\Actions\Auth;

use App\Exceptions\Auth\InvalidTokenException;
use App\Models\User;
use Illuminate\Support\Facades\Password;

class ResetPasswordAction
{
    public function execute(array $data): void
    {
        $status = Password::reset(
            $data,
            function (User $user, string $password) {
                $user->forceFill(['password' => $password])->save();
                $user->tokens()->delete();
            }
        );

        if ($status !== Password::PASSWORD_RESET) {
            throw new InvalidTokenException('Invalid or expired reset token');
        }
    }
}
