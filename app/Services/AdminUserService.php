<?php

namespace App\Services;

use App\Actions\Admin\UpdateUserRoleAction;
use App\Actions\Admin\UpdateUserStatusAction;
use App\Models\User;

class AdminUserService
{
    public function __construct(
        private UpdateUserStatusAction $updateStatusAction,
        private UpdateUserRoleAction $updateRoleAction,
    ) {}

    public function updateStatus(User $user, bool $isActive): User
    {
        return $this->updateStatusAction->execute($user, $isActive);
    }

    public function updateRole(User $user, string $roleId): User
    {
        return $this->updateRoleAction->execute($user, $roleId);
    }
}
