<?php

namespace App\Modules\Roles\Controllers;

use App\Http\Controllers\Controller;
use App\Helpers\ApiResponse;
use App\Modules\Roles\Requests\StorePermissionRequest;
use App\Modules\Roles\Requests\UpdatePermissionRequest;
use App\Modules\Roles\Resources\PermissionResource;
use App\Modules\Roles\Services\PermissionService;
use Illuminate\Http\Request;

class PermissionController extends Controller
{
    public function __construct(
        protected PermissionService $permissionService
    ) {}

    public function index(Request $request)
    {
        $perPage = min(max((int) $request->query('per_page', 15), 1), 100);

        $permissions = $this->permissionService->getAllPermissions($perPage);

        return ApiResponse::success([
            'items' => PermissionResource::collection(
                $permissions->getCollection()
            )->resolve(),

            'pagination' => [
                'current_page' => $permissions->currentPage(),
                'per_page' => $permissions->perPage(),
                'total' => $permissions->total(),
                'last_page' => $permissions->lastPage(),
                'from' => $permissions->firstItem(),
                'to' => $permissions->lastItem(),
            ],
        ], 'Permissions fetched successfully');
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
