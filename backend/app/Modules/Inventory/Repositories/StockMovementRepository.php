<?php

namespace App\Modules\Inventory\Repositories;

use App\Modules\Inventory\Models\StockMovement;
use App\Modules\Inventory\Repositories\Contracts\StockMovementRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class StockMovementRepository implements StockMovementRepositoryInterface
{
    public function paginate(int $perPage = 15, array $filters = []): LengthAwarePaginator
    {
        return StockMovement::with(['medicineBatch.medicine', 'createdBy'])
            ->when($filters['search'] ?? null, fn($q, $search) =>
                $q->where('notes', 'like', "%{$search}%")
                    ->orWhereHas('medicineBatch', fn($batch) =>
                        $batch->where('batch_number', 'like', "%{$search}%")
                            ->orWhereHas('medicine', fn($medicine) =>
                                $medicine->where('name', 'like', "%{$search}%")
                            )
                    )
            )
            ->when(isset($filters['medicine_batch_id']), fn($q) =>
                $q->where('medicine_batch_id', $filters['medicine_batch_id'])
            )
            ->when(isset($filters['type']), fn($q) =>
                $q->where('type', $filters['type'])
            )
            ->latest()
            ->paginate($perPage);
    }

    public function all(): Collection
    {
        return StockMovement::with(['medicineBatch.medicine', 'createdBy'])
            ->latest()
            ->get();
    }

    public function findById(int $id): ?StockMovement
    {
        return StockMovement::with(['medicineBatch.medicine', 'createdBy'])->find($id);
    }

    public function create(array $data): StockMovement
    {
        return StockMovement::create($data)->load(['medicineBatch.medicine', 'createdBy']);
    }

    public function delete(int $id): bool
    {
        return (bool) StockMovement::findOrFail($id)->delete();
    }
}
