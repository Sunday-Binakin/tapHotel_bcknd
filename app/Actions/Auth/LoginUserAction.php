<?php

namespace App\Actions\Auth;

use App\Exceptions\Auth\AccountDeactivatedException;
use App\Exceptions\Auth\InvalidCredentialsException;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class LoginUserAction
{
    public function execute(string $email, string $password): User
    {
        if (!Auth::attempt(['email' => $email, 'password' => $password])) {
            throw new InvalidCredentialsException();
        }

        $user = User::where('email', $email)->firstOrFail();

        if (!$user->is_active) {
            throw new AccountDeactivatedException();
        }

        return $user;
    }
}
