<?php

namespace App\Modules\Roles\Repositories\Contracts;

use App\Modules\Roles\Models\Permission;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface PermissionRepositoryInterface
{
    public function paginate(int $perPage = 15): LengthAwarePaginator;


    public function findById(int $id): ?Permission;

    public function create(array $data): Permission;

    public function update(int $id, array $data): Permission;

    public function delete(int $id): bool;
}