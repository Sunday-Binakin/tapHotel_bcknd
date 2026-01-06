<?php

namespace App\Services;

use App\Mail\PasswordResetMail;
use App\Mail\VerifyEmailMail;
use App\Mail\WelcomeMail;
use App\Models\User;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class EmailService
{
    /**
     * Send email with error handling and logging
     */
    public function send(mixed $mailable, string $recipient): bool
    {
        try {
            Mail::to($recipient)->send($mailable);

            Log::channel('api')->info('Email sent successfully', [
                'recipient' => $recipient,
                'mailable' => get_class($mailable),
                'timestamp' => now()->toIso8601String(),
            ]);

            return true;
        } catch (\Exception $e) {
            Log::channel('api')->error('Email sending failed', [
                'recipient' => $recipient,
                'mailable' => get_class($mailable),
                'error' => $e->getMessage(),
                'timestamp' => now()->toIso8601String(),
            ]);

            // In production, you might want to:
            // - Retry with exponential backoff
            // - Store in database for later retry
            // - Alert admin
            
            if (app()->isProduction()) {
                // Don't throw in production, log and continue
                return false;
            }

            // In development, throw to see the error
            throw $e;
        }
    }

    /**
     * Send verification email
     */
    public function sendVerificationEmail(User $user, string $verificationToken): bool
    {
        $verificationUrl = config('app.frontend_url', config('app.url')) . '/verify-email?token=' . $verificationToken;

        return $this->send(
            new VerifyEmailMail($user, $verificationToken, $verificationUrl),
            $user->email
        );
    }

    /**
     * Send password reset email
     */
    public function sendPasswordResetEmail(User $user, string $resetToken): bool
    {
        $resetUrl = config('app.frontend_url', config('app.url')) . '/reset-password?token=' . $resetToken . '&email=' . urlencode($user->email);

        return $this->send(
            new PasswordResetMail($user->first_name, $resetUrl, $user->email),
            $user->email
        );
    }

    /**
     * Send welcome email
     */
    public function sendWelcomeEmail(User $user): bool
    {
        return $this->send(new WelcomeMail($user), $user->email);
    }
}
