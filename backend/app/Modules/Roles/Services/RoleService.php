<?php

namespace App\Modules\Roles\Services;

use App\Modules\Roles\Models\Role;
use App\Modules\Roles\Repositories\Contracts\RoleRepositoryInterface;

class RoleService
{
    public function __construct(
        protected RoleRepositoryInterface $roleRepository
    ) {}

    public function getAllRoles()
    {
        return $this->roleRepository->all();
    }

    public function getRoleById(int $id): ?Role
    {
        return $this->roleRepository->findById($id);
    }

    public function createRole(array $data): Role
    {
        $data['slug'] = str()->slug($data['name']);

        return $this->roleRepository->create($data);
    }

    public function updateRole(int $id, array $data): Role
    {
        if (isset($data['name'])) {
            $data['slug'] = str()->slug($data['name']);
        }

        return $this->roleRepository->update($id, $data);
    }

    public function deleteRole(int $id): bool
    {
        return $this->roleRepository->delete($id);
    }
}