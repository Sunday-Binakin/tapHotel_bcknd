<?php

namespace App\Actions\Admin;

use App\Models\User;

class UpdateUserStatusAction
{
    public function execute(User $user, bool $isActive): User
    {
        $user->is_active = $isActive;
        $user->save();

        if (!$isActive) {
            $user->tokens()->delete();
        }

        return $user->fresh();
    }
}
