<?php

namespace App\Actions\Admin;

use App\Models\User;

class UpdateUserRoleAction
{
    public function execute(User $user, string $roleId): User
    {
        $user->role_id = $roleId;
        $user->save();

        return $user->fresh();
    }
}
