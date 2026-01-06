<?php

namespace App\Http\Controllers\Api\V1;

use App\Constants\ResponseMessage;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateUserRoleRequest;
use App\Http\Resources\UserResource;
use App\Http\Resources\UserCollection;
use App\Models\User;
use App\Services\AdminUserService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AdminUserController extends Controller
{
    public function __construct(
        private AdminUserService $adminUserService
    ) {}

    /**
     * Get all users
     * 
     * @group Admin
     */
    public function index(Request $request): JsonResponse
    {
        $users = User::with('role')->paginate(15);

        return $this->paginatedResponse(
            new UserCollection($users),
            ResponseMessage::USERS_RETRIEVED
        );
    }

    /**
     * Get single user
     * 
     * @group Admin
     */
    public function show(User $user): JsonResponse
    {
        return $this->resourceResponse(
            new UserResource($user->load('role')),
            ResponseMessage::USER_RETRIEVED
        );
    }

    /**
     * Update user status
     * 
     * @group Admin
     */
    public function updateStatus(Request $request, User $user): JsonResponse
    {
        $request->validate([
            'is_active' => ['required', 'boolean'],
        ]);

        $updatedUser = $this->adminUserService->updateStatus(
            $user,
            $request->is_active
        );

        $message = $request->is_active 
            ? ResponseMessage::USER_ACTIVATED
            : ResponseMessage::USER_DEACTIVATED;

        return $this->resourceResponse(
            new UserResource($updatedUser->load('role')),
            $message
        );
    }

    /**
     * Update user role
     * 
     * @group Admin
     */
    public function updateRole(UpdateUserRoleRequest $request, User $user): JsonResponse
    {
        $updatedUser = $this->adminUserService->updateRole(
            $user,
            $request->role_id
        );

        return $this->resourceResponse(
            new UserResource($updatedUser->load('role')),
            ResponseMessage::USER_ROLE_UPDATED
        );
    }

    /**
     * Delete user
     * 
     * @group Admin
     */
    public function destroy(User $user): JsonResponse
    {
        $user->delete();

        return $this->noContentResponse();
    }
}
