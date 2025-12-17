<?php

namespace App\Http\Controllers\Api;

use App\Actions\Auth\LoginAction;
use App\Actions\Auth\LogoutAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Http\Resources\AuthUserResource;
use App\Http\Responses\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    /**
     * Authenticate user and return a token.
     */
    public function login(LoginRequest $request, LoginAction $action): JsonResponse
    {
        $result = $action->execute($request->validated());

        if (! $result) {
            return ApiResponse::error(message: 'Invalid credentials', code: 401);
        }

        return ApiResponse::success(
            data: [
                'user' => new AuthUserResource($result['user']),
                'token' => $result['token'],
            ],
            message: 'Login successful'
        );
    }

    /**
     * Revoke the current user's token.
     */
    public function logout(Request $request, LogoutAction $action): JsonResponse
    {
        $action->execute($request->user());

        return ApiResponse::success(message: 'Logged out successfully');
    }
}
