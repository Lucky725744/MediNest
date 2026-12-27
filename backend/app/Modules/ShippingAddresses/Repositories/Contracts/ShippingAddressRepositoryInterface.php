<?php

namespace App\Modules\ShippingAddresses\Repositories\Contracts;

use App\Modules\ShippingAddresses\Models\ShippingAddress;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

interface ShippingAddressRepositoryInterface
{
    public function paginate(int $perPage = 15, array $filters = []): LengthAwarePaginator;
    public function all(array $filters = []): Collection;
    public function findById(int $id): ?ShippingAddress;
    public function create(array $data): ShippingAddress;
    public function update(int $id, array $data): ShippingAddress;
    public function delete(int $id): bool;
}
