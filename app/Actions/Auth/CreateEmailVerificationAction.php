<?php

namespace App\Actions\Auth;

use App\Models\EmailVerification;
use App\Models\User;
use App\Services\EmailService;
use Illuminate\Support\Str;

class CreateEmailVerificationAction
{
    public function __construct(
        private EmailService $emailService
    ) {}

    public function execute(User $user): EmailVerification
    {
        // Delete old tokens
        EmailVerification::where('user_id', $user->id)->delete();

        $token = Str::random(64);

        $verification = EmailVerification::create([
            'user_id' => $user->id,
            'token' => $token,
            'expires_at' => now()->addHours(24),
        ]);

        // Send verification email
        $this->emailService->sendVerificationEmail($user, $token);

        return $verification;
    }
}
