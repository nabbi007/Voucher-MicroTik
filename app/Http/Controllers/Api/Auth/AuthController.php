<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\User;
use App\Services\Auth\AuthService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function __construct(private AuthService $authService)
    {
    }

    /**
     * Authenticate user and issue Sanctum token.
     */
    public function login(LoginRequest $request): JsonResponse
    {
        $result = $this->authService->login($request->validated());
        $redirectTo = $result['user']->role === User::ROLE_SUPER_ADMIN
            ? '/admin/dashboard'
            : '/vendor/dashboard';

        return response()
            ->json([
            'success' => true,
            'data' => [
                'user' => [
                    'id' => $result['user']->id,
                    'name' => $result['user']->name,
                    'email' => $result['user']->email,
                    'role' => $result['user']->role,
                    'status' => $result['user']->status,
                ],
                'redirect_to' => $redirectTo,
            ],
            'message' => 'Login successful.',
        ], 200)
            ->cookie(
                'access_token',
                $result['token'],
                (int) config('sanctum.expiration', 30),
                '/',
                null,
                (bool) config('session.secure_cookie', false),
                true,
                false,
                'lax'
            );
    }

    /**
     * Revoke current Sanctum token.
     */
    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()?->delete();

        return response()->json([
            'success' => true,
            'data' => null,
            'message' => 'Logout successful.',
        ], 200)->withoutCookie('access_token');
    }
}
