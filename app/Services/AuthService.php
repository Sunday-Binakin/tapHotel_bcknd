<?php

namespace App\Services;

use App\Actions\Auth\ChangePasswordAction;
use App\Actions\Auth\CreateEmailVerificationAction;
use App\Actions\Auth\GenerateTokenAction;
use App\Actions\Auth\LoginUserAction;
use App\Actions\Auth\LogoutUserAction;
use App\Actions\Auth\RefreshTokenAction;
use App\Actions\Auth\RegisterUserAction;
use App\Actions\Auth\ResendVerificationAction;
use App\Actions\Auth\ResetPasswordAction;
use App\Actions\Auth\SendPasswordResetLinkAction;
use App\Actions\Auth\UpdateProfileAction;
use App\Actions\Auth\VerifyEmailAction;
use App\Models\User;

class AuthService
{
    public function __construct(
        private RegisterUserAction $registerAction,
        private LoginUserAction $loginAction,
        private LogoutUserAction $logoutAction,
        private GenerateTokenAction $generateTokenAction,
        private CreateEmailVerificationAction $createVerificationAction,
        private VerifyEmailAction $verifyEmailAction,
        private SendPasswordResetLinkAction $sendPasswordResetAction,
        private ResetPasswordAction $resetPasswordAction,
        private ChangePasswordAction $changePasswordAction,
        private UpdateProfileAction $updateProfileAction,
        private RefreshTokenAction $refreshTokenAction,
        private ResendVerificationAction $resendVerificationAction,
    ) {}

    public function register(array $data): array
    {
        $user = $this->registerAction->execute($data);
        $verification = $this->createVerificationAction->execute($user);
        $token = $this->generateTokenAction->execute($user);

        // TODO: Send verification email

        return [
            'user' => $user->load('role'),
            'access_token' => $token,
            'verification_token' => $verification->token,
        ];
    }

    public function login(string $email, string $password): array
    {
        $user = $this->loginAction->execute($email, $password);
        $token = $this->generateTokenAction->execute($user);

        return [
            'user' => $user->load('role'),
            'access_token' => $token,
        ];
    }

    public function logout(User $user, $currentToken): void
    {
        $this->logoutAction->execute($user, $currentToken);
    }

    public function verifyEmail(string $token): void
    {
        $this->verifyEmailAction->execute($token);
    }

    public function resendVerification(User $user): string
    {
        return $this->resendVerificationAction->execute($user);
    }

    public function forgotPassword(string $email): void
    {
        $this->sendPasswordResetAction->execute($email);
    }

    public function resetPassword(array $data): void
    {
        $this->resetPasswordAction->execute($data);
    }

    public function changePassword(User $user, string $currentPassword, string $newPassword, $currentToken): void
    {
        $this->changePasswordAction->execute($user, $currentPassword, $newPassword, $currentToken);
    }

    public function updateProfile(User $user, array $data): User
    {
        return $this->updateProfileAction->execute($user, $data);
    }

    public function refreshToken(User $user, $currentToken): string
    {
        return $this->refreshTokenAction->execute($user, $currentToken);
    }
}
