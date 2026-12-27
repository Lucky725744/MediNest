<?php

namespace App\Modules\Orders\Repositories\Contracts;

use App\Modules\Orders\Models\Order;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use App\Modules\Orders\Enums\OrderStatus;



interface OrderRepositoryInterface
{
    public function paginate(int $perPage = 15, array $filters = []): LengthAwarePaginator;
    public function all(): Collection;
    public function findById(int $id): ?Order;
    public function create(array $data): Order;
    public function update(int $id, array $data): Order;
    public function delete(int $id): bool;
    public function updateStatus(int $id, OrderStatus $status): Order;
    public function createItems(Order $order, array $items): void;
}
