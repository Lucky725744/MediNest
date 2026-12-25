<?php

namespace App\Modules\Users\Controllers;

use App\Http\Controllers\Controller;
use App\Helpers\ApiResponse;
use App\Modules\Users\Requests\StoreUserRequest;
use App\Modules\Users\Requests\UpdateUserRequest;
use App\Modules\Users\Services\UserService;
use App\Modules\Users\Resources\UserResource;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function __construct(
        protected UserService $userService
    ) {}

    public function index(Request $request)
    {
        $perPage = min(max((int) $request->query('per_page', 15), 1), 100);

        $users = $this->userService->getAllUsers($perPage);

        return ApiResponse::success([
            'items' => UserResource::collection(
                $users->getCollection()
            )->resolve(),

            'pagination' => [
                'current_page' => $users->currentPage(),
                'per_page' => $users->perPage(),
                'total' => $users->total(),
                'last_page' => $users->lastPage(),
                'from' => $users->firstItem(),
                'to' => $users->lastItem(),
            ],
        ], 'Users fetched successfully');
    }

    public function store(StoreUserRequest $request)
    {
        $user = $this->userService->createUser(
            $request->validated()
        );

        return ApiResponse::success(
            (new UserResource($user))->resolve(),
            'User created successfully',
            201
        );
    }

    public function show(int $user)
    {
        $user = $this->userService->getUserById($user);

        if (!$user) {
            return ApiResponse::error('User not found', 404);
        }

        return ApiResponse::success(
            (new UserResource($user))->resolve(),
            'User fetched successfully'
        );
    }

    public function update(UpdateUserRequest $request, int $user)
    {
        $updatedUser = $this->userService->updateUser(
            $user,
            $request->validated()
        );

        return ApiResponse::success(
            (new UserResource($updatedUser))->resolve(),
            'User updated successfully'
        );
    }

    public function destroy(int $user)
    {
        $this->userService->deleteUser($user);

        return ApiResponse::success(
            null,
            'User deleted successfully'
        );
    }
}
