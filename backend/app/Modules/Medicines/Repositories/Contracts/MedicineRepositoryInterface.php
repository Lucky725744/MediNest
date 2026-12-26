<?php
namespace App\Modules\Medicines\Repositories\Contracts;
use App\Modules\Medicines\Models\Medicine;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

interface MedicineRepositoryInterface
{
    public function paginate(int $perPage = 15, array $filters = []): LengthAwarePaginator;
    public function all(): Collection;
    public function findById(int $id): ?Medicine;
    public function create(array $data): Medicine;
    public function update(int $id, array $data): Medicine;
    public function delete(int $id): bool;
}
