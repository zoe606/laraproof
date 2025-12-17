<?php

namespace App\Http\Controllers\Api;

use App\Actions\User\CreateUserAction;
use App\Actions\User\ListUsersAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\IndexUserRequest;
use App\Http\Requests\StoreUserRequest;
use App\Http\Resources\UserResource;
use App\Http\Responses\ApiResponse;
use Illuminate\Http\JsonResponse;

class UserController extends Controller
{
    /**
     * Store a newly created user.
     */
    public function store(StoreUserRequest $request, CreateUserAction $action): JsonResponse
    {
        $user = $action->execute($request->validated());

        return ApiResponse::success(
            data: new UserResource($user),
            message: 'User created successfully',
            code: 201
        );
    }

    /**
     * Display a listing of active users.
     */
    public function index(IndexUserRequest $request, ListUsersAction $action): JsonResponse
    {
        $users = $action->execute(
            search: $request->validated('search'),
            sortBy: $request->validated('sortBy', 'created_at'),
            page: $request->validated('page', 1),
        );

        return ApiResponse::paginated(
            paginator: $users,
            items: UserResource::collection($users),
        );
    }
}
