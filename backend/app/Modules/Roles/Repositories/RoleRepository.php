<?php

namespace App\Modules\Roles\Repositories;

use App\Modules\Roles\Models\Role;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use App\Modules\Roles\Repositories\Contracts\RoleRepositoryInterface;
use Illuminate\Support\Facades\DB;

class RoleRepository implements RoleRepositoryInterface
{
    public function paginate(int $perPage = 15): LengthAwarePaginator
    {
        return Role::with('permissions')
            ->latest()
            ->paginate($perPage);
    }

    public function all(): Collection
    {
        return Role::with('permissions')
            ->latest()
            ->get();
    }

    public function findById(int $id): ?Role
    {
        return Role::with('permissions')->find($id);
    }

    public function create(array $data): Role
    {
        $permissionIds = $data['permission_ids'] ?? [];

        unset($data['permission_ids']);

        $role = Role::create($data);

        if (!empty($permissionIds)) {
            $role->permissions()->sync($permissionIds);
        }

        return $role->load('permissions');
    }

    public function update(int $id, array $data): Role
    {
       
        $role = Role::findOrFail($id);

        $permissionIds = $data['permission_ids'] ?? null;

        unset($data['permission_ids']);

        $role->update($data);

        if ($permissionIds !== null) {
            $role->permissions()->sync($permissionIds);
        }

        return $role->load('permissions');
    }

    public function delete(int $id): bool
    {
        return DB::transaction(function () use ($id) {
            $role = Role::findOrFail($id);

            $role->permissions()->detach();

            return (bool) $role->delete();
        });
    }
}