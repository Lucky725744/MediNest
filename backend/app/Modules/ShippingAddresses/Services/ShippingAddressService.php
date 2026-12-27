<?php

namespace App\Modules\ShippingAddresses\Services;

use App\Modules\ShippingAddresses\Models\ShippingAddress;
use App\Modules\ShippingAddresses\Repositories\Contracts\ShippingAddressRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class ShippingAddressService
{
    public function __construct(
        protected ShippingAddressRepositoryInterface $repository
    ) {}

    public function getAll(int $perPage = 15, array $filters = []): LengthAwarePaginator
    {
        return $this->repository->paginate($perPage, $filters);
    }

    public function getById(int $id): ?ShippingAddress
    {
        return $this->repository->findById($id);
    }

    public function getByUser(int $userId): Collection
    {
        return $this->repository->all(['user_id' => $userId]);
    }

    public function create(array $data): ShippingAddress
    {
        return DB::transaction(function () use ($data) {
            if ($data['is_default'] ?? false) {
                ShippingAddress::where('user_id', $data['user_id'])
                    ->update(['is_default' => false]);
            }

            return $this->repository->create($data);
        });
    }

    public function update(int $id, array $data): ShippingAddress
    {
        return DB::transaction(function () use ($id, $data) {
            $address = $this->repository->findById($id);

            if (!$address) {
                throw new \Illuminate\Database\Eloquent\ModelNotFoundException();
            }

            if ($data['is_default'] ?? false) {
                ShippingAddress::where('user_id', $address->user_id)
                    ->where('id', '!=', $id)
                    ->update(['is_default' => false]);
            }

            return $this->repository->update($id, $data);
        });
    }

    public function delete(int $id): bool
    {
        return $this->repository->delete($id);
    }
}
