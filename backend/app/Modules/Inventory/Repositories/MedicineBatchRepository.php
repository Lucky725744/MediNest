<?php

namespace App\Modules\Inventory\Repositories;

use App\Modules\Inventory\Models\MedicineBatch;
use App\Modules\Inventory\Repositories\Contracts\MedicineBatchRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class MedicineBatchRepository implements MedicineBatchRepositoryInterface
{
    public function paginate(int $perPage = 15, array $filters = []): LengthAwarePaginator
    {
        return MedicineBatch::with('medicine')
            ->when($filters['search'] ?? null, fn($q, $search) =>
                $q->where(fn($query) =>
                    $query->where('batch_number', 'like', "%{$search}%")
                        ->orWhereHas('medicine', fn($medicine) =>
                            $medicine->where('name', 'like', "%{$search}%")
                        )
                )
            )
            ->when(isset($filters['medicine_id']), fn($q) =>
                $q->where('medicine_id', $filters['medicine_id'])
            )
            ->when(isset($filters['is_active']), fn($q) =>
                $q->where('is_active', $filters['is_active'])
            )
            ->orderBy('expiry_date')
            ->paginate($perPage);
    }

    public function all(): Collection
    {
        return MedicineBatch::with('medicine')->orderBy('expiry_date')->get();
    }

    public function findById(int $id): ?MedicineBatch
    {
        return MedicineBatch::with('medicine')->find($id);
    }

    public function create(array $data): MedicineBatch
    {
        return MedicineBatch::create($data)->load('medicine');
    }

    public function update(int $id, array $data): MedicineBatch
    {
        $batch = MedicineBatch::findOrFail($id);
        $batch->update($data);
        return $batch->load('medicine');
    }

    public function delete(int $id): bool
    {
        $batch = MedicineBatch::findOrFail($id);

        if ($batch->stockMovements()->exists()) {
            throw new \Exception('Cannot delete a batch with stock movement history.');
        }

        return (bool) $batch->delete();
    }
}
