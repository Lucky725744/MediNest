<?php

namespace App\Modules\Roles\Repositories;

use App\Modules\Roles\Models\Role;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use App\Modules\Roles\Repositories\Contracts\RoleRepositoryInterface;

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
        $role = Role::create($data);

        return $role->load('permissions');
    }

    public function update(int $id, array $data): Role
    {
        $role = Role::findOrFail($id);

        $role->update($data);

        return $role->load('permissions');
    }

    public function delete(int $id): bool
    {
        $role = Role::findOrFail($id);

        return (bool) $role->delete();
    }
}