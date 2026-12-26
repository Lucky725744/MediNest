<?php

namespace App\Modules\Inventory\Services;

use App\Modules\Inventory\Models\MedicineBatch;
use App\Modules\Inventory\Models\StockMovement;
use App\Modules\Inventory\Repositories\Contracts\StockMovementRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class StockMovementService
{
    public function __construct(
        protected StockMovementRepositoryInterface $stockMovementRepository
    ) {}

    public function getAllMovements(int $perPage = 15, array $filters = []): LengthAwarePaginator
    {
        return $this->stockMovementRepository->paginate($perPage, $filters);
    }

    public function getMovementById(int $id): ?StockMovement
    {
        return $this->stockMovementRepository->findById($id);
    }

    public function stockIn(array $data): StockMovement
    {
        return DB::transaction(function () use ($data) {
            $batch = MedicineBatch::lockForUpdate()->findOrFail($data['medicine_batch_id']);

            $batch->increment('quantity', $data['quantity']);

            $data['type'] = 'IN';
            $data['created_by'] = auth()->id();

            return $this->stockMovementRepository->create($data);
        });
    }

    public function stockOut(array $data): StockMovement
    {
        return DB::transaction(function () use ($data) {
            $batch = MedicineBatch::lockForUpdate()->findOrFail($data['medicine_batch_id']);

            if ($batch->quantity < $data['quantity']) {
                throw ValidationException::withMessages([
                    'quantity' => 'Insufficient stock available.',
                ]);
            }

            if (!$batch->is_active || $batch->expiry_date->isPast()) {
                throw ValidationException::withMessages([
                    'medicine_batch_id' => 'This batch is inactive or expired.',
                ]);
            }

            $batch->decrement('quantity', $data['quantity']);

            $data['type'] = 'OUT';
            $data['created_by'] = auth()->id();

            return $this->stockMovementRepository->create($data);
        });
    }

    public function adjustStock(array $data): StockMovement
    {
        return DB::transaction(function () use ($data) {
            $batch = MedicineBatch::lockForUpdate()->findOrFail($data['medicine_batch_id']);

            $difference = $data['quantity'];
            $newQuantity = $batch->quantity + $difference;

            if ($newQuantity < 0) {
                throw ValidationException::withMessages([
                    'quantity' => 'Stock adjustment cannot make quantity negative.',
                ]);
            }

            $batch->update(['quantity' => $newQuantity]);

            $data['type'] = 'ADJUSTMENT';
            $data['created_by'] = auth()->id();

            return $this->stockMovementRepository->create($data);
        });
    }
}
