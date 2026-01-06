<?php

namespace App\Http\Controllers\Api\V1;

use App\Constants\ResponseMessage;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\ChangePasswordRequest;
use App\Http\Requests\Auth\ForgotPasswordRequest;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Http\Requests\Auth\ResetPasswordRequest;
use App\Http\Requests\Auth\UpdateProfileRequest;
use App\Http\Resources\AuthResource;
use App\Http\Resources\UserResource;
use App\Services\AuthService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function __construct(
        private AuthService $authService
    ) {}

    /**
     * Register a new user
     * 
     * @group Authentication
     * @unauthenticated
     */
    public function register(RegisterRequest $request): JsonResponse
    {
        $result = $this->authService->register($request->validated());

        return $this->resourceResponse(
            new AuthResource([
                'user' => $result['user'],
                'access_token' => $result['access_token'],
            ]),
            ResponseMessage::AUTH_REGISTER_SUCCESS,
            201
        );
    }

    /**
     * Login user
     * 
     * @group Authentication
     * @unauthenticated
     */
    public function login(LoginRequest $request): JsonResponse
    {
        $result = $this->authService->login(
            $request->email,
            $request->password
        );

        return $this->resourceResponse(
            new AuthResource([
                'user' => $result['user'],
                'access_token' => $result['access_token'],
            ]),
            ResponseMessage::AUTH_LOGIN_SUCCESS
        );
    }

    /**
     * Logout user
     * 
     * @group Authentication
     */
    public function logout(Request $request): JsonResponse
    {
        $this->authService->logout(
            $request->user(),
            $request->user()->currentAccessToken()
        );

        return $this->successResponse(
            null,
            ResponseMessage::AUTH_LOGOUT_SUCCESS
        );
    }

    /**
     * Get authenticated user
     * 
     * @group Authentication
     */
    public function user(Request $request): JsonResponse
    {
        return $this->resourceResponse(
            new UserResource($request->user()->load('role')),
            ResponseMessage::USER_PROFILE_RETRIEVED
        );
    }

    /**
     * Send password reset link
     * 
     * @group Authentication
     * @unauthenticated
     */
    public function forgotPassword(ForgotPasswordRequest $request): JsonResponse
    {
        $this->authService->forgotPassword($request->email);

        return $this->successResponse(
            null,
            ResponseMessage::AUTH_PASSWORD_RESET_LINK_SENT
        );
    }

    /**
     * Reset password
     * 
     * @group Authentication
     * @unauthenticated
     */
    public function resetPassword(ResetPasswordRequest $request): JsonResponse
    {
        $this->authService->resetPassword($request->validated());

        return $this->successResponse(
            null,
            ResponseMessage::AUTH_PASSWORD_RESET_SUCCESS
        );
    }

    /**
     * Verify email
     * 
     * @group Authentication
     * @unauthenticated
     */
    public function verifyEmail(string $token): JsonResponse
    {
        $this->authService->verifyEmail($token);

        return $this->successResponse(
            null,
            ResponseMessage::AUTH_EMAIL_VERIFIED
        );
    }

    /**
     * Resend verification email
     * 
     * @group Authentication
     */
    public function resendVerification(Request $request): JsonResponse
    {
        $this->authService->resendVerification($request->user());

        return $this->successResponse(
            null,
            ResponseMessage::AUTH_VERIFICATION_EMAIL_SENT
        );
    }

    /**
     * Change password
     * 
     * @group Authentication
     */
    public function changePassword(ChangePasswordRequest $request): JsonResponse
    {
        $this->authService->changePassword(
            $request->user(),
            $request->current_password,
            $request->password,
            $request->user()->currentAccessToken()
        );

        return $this->successResponse(
            null,
            ResponseMessage::AUTH_PASSWORD_CHANGED
        );
    }

    /**
     * Update profile
     * 
     * @group Authentication
     */
    public function updateProfile(UpdateProfileRequest $request): JsonResponse
    {
        $user = $this->authService->updateProfile(
            $request->user(),
            $request->validated()
        );

        return $this->resourceResponse(
            new UserResource($user->load('role')),
            ResponseMessage::USER_PROFILE_UPDATED
        );
    }

    /**
     * Refresh token
     * 
     * @group Authentication
     */
    public function refreshToken(Request $request): JsonResponse
    {
        $token = $this->authService->refreshToken(
            $request->user(),
            $request->user()->currentAccessToken()
        );

        return $this->successResponse(
            [
                'access_token' => $token,
                'token_type' => 'Bearer',
                'expires_in' => config('sanctum.expiration') ? config('sanctum.expiration') * 60 : null,
            ],
            ResponseMessage::AUTH_TOKEN_REFRESHED
        );
    }
}
