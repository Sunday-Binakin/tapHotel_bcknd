<?php

namespace App\Actions\Auth;

use App\Exceptions\Auth\InvalidTokenException;
use App\Exceptions\Auth\TokenExpiredException;
use App\Models\EmailVerification;

class VerifyEmailAction
{
    public function execute(string $token): void
    {
        $verification = EmailVerification::where('token', $token)->first();

        if (!$verification) {
            throw new InvalidTokenException('Invalid verification token');
        }

        if ($verification->isExpired()) {
            throw new TokenExpiredException('Verification token has expired');
        }

        $user = $verification->user;
        $user->email_verified_at = now();
        $user->save();

        $verification->delete();
    }
}
