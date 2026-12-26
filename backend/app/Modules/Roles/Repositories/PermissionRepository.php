<?php

namespace App\Modules\Roles\Repositories;

use App\Modules\Roles\Models\Permission;
use Illuminate\Database\Eloquent\Collection;
use App\Modules\Roles\Repositories\Contracts\PermissionRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class PermissionRepository implements PermissionRepositoryInterface
{

    public function paginate(int $perPage = 25): LengthAwarePaginator
    {
        return Permission::latest()->paginate($perPage);
    }
    public function all(): Collection
    {
        return Permission::latest()->get();
    }

    public function findById(int $id): ?Permission
    {
        return Permission::find($id);
    }

    public function create(array $data): Permission
    {
        return Permission::create($data);
    }

    public function update(int $id, array $data): Permission
    {
        $permission = Permission::findOrFail($id);

        $permission->update($data);

        return $permission;
    }

    public function delete(int $id): bool
    {
        $permission = Permission::findOrFail($id);

        return $permission->delete();
    }
}