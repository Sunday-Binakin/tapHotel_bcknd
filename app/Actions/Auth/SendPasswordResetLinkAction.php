<?php

namespace App\Actions\Auth;

use App\Models\User;
use App\Services\EmailService;
use Illuminate\Support\Facades\Password;

class SendPasswordResetLinkAction
{
    public function __construct(
        private EmailService $emailService
    ) {}

    public function execute(string $email): void
    {
        $user = User::where('email', $email)->first();

        if (!$user) {
            // Don't reveal if email exists (security best practice)
            return;
        }

        $token = Password::createToken($user);

        // Send password reset email
        $this->emailService->sendPasswordResetEmail($user, $token);
    }
}
