<?php

namespace App\Actions\Auth;

use App\Models\Role;
use App\Models\User;
use App\Services\EmailService;

class RegisterUserAction
{
    public function __construct(
        private EmailService $emailService
    ) {}

    public function execute(array $data): User
    {
        $guestRole = Role::guest();

        if (!$guestRole) {
            throw new \Exception('Guest role not found');
        }

        $user = User::create([
            'role_id' => $guestRole->id,
            'first_name' => $data['first_name'],
            'last_name' => $data['last_name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'password' => $data['password'],
        ]);

        // Send welcome email
        $this->emailService->sendWelcomeEmail($user);

        return $user;
    }
}
