<?php

namespace App\Modules\Roles\Repositories;

use App\Modules\Roles\Models\Role;
use Illuminate\Database\Eloquent\Collection;
use App\Modules\Roles\Repositories\Contracts\RoleRepositoryInterface;

class RoleRepository implements RoleRepositoryInterface
{
    public function all(): Collection
    {
        return Role::latest()->get();
    }

    public function findById(int $id): ?Role
    {
        return Role::find($id);
    }

    public function create(array $data): Role
    {
        return Role::create($data);
    }

    public function update(int $id, array $data): Role
    {
        $role = Role::findOrFail($id);

        $role->update($data);

        return $role;
    }

    public function delete(int $id): bool
    {
        $role = Role::findOrFail($id);

        return $role->delete();
    }
}