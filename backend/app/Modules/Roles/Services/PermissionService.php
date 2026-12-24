<?php

namespace App\Modules\Roles\Services;

use App\Modules\Roles\Models\Permission;
use App\Modules\Roles\Repositories\Contracts\PermissionRepositoryInterface;

class PermissionService
{
    public function __construct(
        protected PermissionRepositoryInterface $permissionRepository
    ) {}

    public function getAllPermissions()
    {
        return $this->permissionRepository->all();
    }

    public function getPermissionById(int $id): ?Permission
    {
        return $this->permissionRepository->findById($id);
    }

    public function createPermission(array $data): Permission
    {
        $data['slug'] = str()->slug($data['name'], '.');

        return $this->permissionRepository->create($data);
    }

    public function updatePermission(int $id, array $data): Permission
    {
        if (isset($data['name'])) {
            $data['slug'] = str()->slug($data['name'], '.');
        }

        return $this->permissionRepository->update($id, $data);
    }

    public function deletePermission(int $id): bool
    {
        return $this->permissionRepository->delete($id);
    }
}