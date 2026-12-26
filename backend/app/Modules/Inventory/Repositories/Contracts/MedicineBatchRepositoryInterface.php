<?php

namespace App\Modules\Inventory\Repositories\Contracts;

use App\Modules\Inventory\Models\MedicineBatch;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

interface MedicineBatchRepositoryInterface
{
    public function paginate(int $perPage = 15, array $filters = []): LengthAwarePaginator;

    public function all(): Collection;

    public function findById(int $id): ?MedicineBatch;

    public function create(array $data): MedicineBatch;

    public function update(int $id, array $data): MedicineBatch;

    public function delete(int $id): bool;
}
