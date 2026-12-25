<?php

namespace App\Modules\Roles\Controllers;

use App\Http\Controllers\Controller;
use App\Helpers\ApiResponse;
use App\Modules\Roles\Requests\StorePermissionRequest;
use App\Modules\Roles\Requests\UpdatePermissionRequest;
use App\Modules\Roles\Resources\PermissionResource;
use App\Modules\Roles\Services\PermissionService;

class PermissionController extends Controller
{
    public function __construct(
        protected PermissionService $permissionService
    ) {}

    public function index()
    {
        $permissions = $this->permissionService->getAllPermissions();

        return ApiResponse::success(
            PermissionResource::collection($permissions)->resolve(),
            'Permissions fetched successfully'
        );
    }

    public function store(StorePermissionRequest $request)
    {
        $permission = $this->permissionService->createPermission(
            $request->validated()
        );

        return ApiResponse::success(
            (new PermissionResource($permission))->resolve(),
            'Permission created successfully',
            201
        );
    }

    public function show(int $id)
    {
        $permission = $this->permissionService->getPermissionById($id);

        if (!$permission) {
            return ApiResponse::error('Permission not found', 404);
        }

        return ApiResponse::success(
            (new PermissionResource($permission))->resolve(),
            'Permission fetched successfully'
        );
    }

    public function update(UpdatePermissionRequest $request, int $id)
    {
        $permission = $this->permissionService->updatePermission(
            $id,
            $request->validated()
        );

        return ApiResponse::success(
            (new PermissionResource($permission))->resolve(),
            'Permission updated successfully'
        );
    }

    public function destroy(int $id)
    {
        $this->permissionService->deletePermission($id);

        return ApiResponse::success(
            null,
            'Permission deleted successfully'
        );
    }
}
