<?php

namespace App\Modules\Roles\Controllers;

use App\Http\Controllers\Controller;
use App\Helpers\ApiResponse;
use App\Modules\Roles\Requests\StoreRoleRequest;
use App\Modules\Roles\Requests\UpdateRoleRequest;
use App\Modules\Roles\Resources\RoleResource;
use App\Modules\Roles\Services\RoleService;
use Illuminate\Http\Request;

class RoleController extends Controller
{
    public function __construct(
        protected RoleService $roleService
    ) {}

    public function index(Request $request)
    {
        $perPage = min(max((int) $request->query('per_page', 15), 1), 100);

        $roles = $this->roleService->getAllRoles($perPage);

        return ApiResponse::success([
            'items' => RoleResource::collection(
                $roles->getCollection()
            )->resolve(),

            'pagination' => [
                'current_page' => $roles->currentPage(),
                'per_page' => $roles->perPage(),
                'total' => $roles->total(),
                'last_page' => $roles->lastPage(),
                'from' => $roles->firstItem(),
                'to' => $roles->lastItem(),
            ],
        ], 'Roles fetched successfully');
    }



    public function store(StoreRoleRequest $request)
    {
        $role = $this->roleService->createRole(
            $request->validated()
        );

        return ApiResponse::success(
            (new RoleResource($role))->resolve(),
            'Role created successfully',
            201
        );
    }

    public function show(int $id)
    {
        $role = $this->roleService->getRoleById($id);

        if (!$role) {
            return ApiResponse::error('Role not found', 404);
        }

        return ApiResponse::success(
            (new RoleResource($role))->resolve(),
            'Role fetched successfully'
        );
    }

    public function update(UpdateRoleRequest $request, int $id)
    {
        $role = $this->roleService->updateRole(
            $id,
            $request->validated()
        );

        return ApiResponse::success(
            (new RoleResource($role))->resolve(),
            'Role updated successfully'
        );
    }

    public function destroy(int $id)
    {
        $this->roleService->deleteRole($id);

        return ApiResponse::success(
            null,
            'Role deleted successfully'
        );
    }
}
