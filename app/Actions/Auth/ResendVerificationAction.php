<?php

namespace App\Actions\Auth;

use App\Exceptions\Validation\ValidationException;
use App\Models\User;

class ResendVerificationAction
{
    public function __construct(
        private CreateEmailVerificationAction $createVerificationAction
    ) {}

    public function execute(User $user): string
    {
        if ($user->hasVerifiedEmail()) {
            throw new ValidationException('Email already verified');
        }

        $verification = $this->createVerificationAction->execute($user);

        return $verification->token;
    }
}
