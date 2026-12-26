<?php

namespace App\Modules\Inventory\Services;

use App\Modules\Inventory\Models\MedicineBatch;
use App\Modules\Inventory\Repositories\Contracts\MedicineBatchRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class MedicineBatchService
{
    public function __construct(
        protected MedicineBatchRepositoryInterface $medicineBatchRepository
    ) {}

    public function getAllBatches(int $perPage = 15, array $filters = []): LengthAwarePaginator
    {
        return $this->medicineBatchRepository->paginate($perPage, $filters);
    }

    public function getAllActiveBatches(): Collection
    {
        return $this->medicineBatchRepository->all();
    }

    public function getBatchById(int $id): ?MedicineBatch
    {
        return $this->medicineBatchRepository->findById($id);
    }

    public function createBatch(array $data): MedicineBatch
    {
        return DB::transaction(function () use ($data) {
            $data['quantity'] = $data['received_quantity'];
            $batch = $this->medicineBatchRepository->create($data);

            $batch->stockMovements()->create([
                'type' => 'IN',
                'quantity' => $data['received_quantity'],
                'reference_type' => 'INITIAL_STOCK',
                'notes' => 'Initial stock received',
                'created_by' => auth()->id(),
            ]);

            return $batch;
        });
    }

    public function updateBatch(int $id, array $data): MedicineBatch
    {
        unset($data['quantity'], $data['received_quantity']);
        return $this->medicineBatchRepository->update($id, $data);
    }

    public function deleteBatch(int $id): bool
    {
        return $this->medicineBatchRepository->delete($id);
    }
}
