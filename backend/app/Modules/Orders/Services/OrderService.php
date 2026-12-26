<?php

namespace App\Modules\Orders\Services;

use App\Modules\Orders\Models\Order;
use App\Modules\Orders\Enums\OrderStatus;
use App\Modules\Orders\Repositories\Contracts\OrderRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class OrderService
{
    public function __construct(
        protected OrderRepositoryInterface $orderRepository
    ) {}

    public function getAllOrders(int $perPage = 15, array $filters = []): LengthAwarePaginator
    {
        return $this->orderRepository->paginate($perPage, $filters);
    }

    public function getAllOrdersList(): Collection
    {
        return $this->orderRepository->all();
    }

    public function getOrderById(int $id): ?Order
    {
        return $this->orderRepository->findById($id);
    }

   public function updateOrderStatus(int $id, OrderStatus $status): Order
    {
        $order = $this->orderRepository->findById($id);

        if (!$order) {
            throw new \Illuminate\Database\Eloquent\ModelNotFoundException();
        }

        $this->validateStatusTransition($order->status, $status);

        return $this->orderRepository->updateStatus($id, $status);
    }

    public function deleteOrder(int $id): bool
    {
        return $this->orderRepository->delete($id);
    }

    private function validateStatusTransition(OrderStatus $current, OrderStatus $next): void
    {
        $allowed = [
            'PENDING' => ['CONFIRMED', 'CANCELLED'],
            'CONFIRMED' => ['PROCESSING', 'CANCELLED'],
            'PROCESSING' => ['PACKED', 'CANCELLED'],
            'PACKED' => ['SHIPPED'],
            'SHIPPED' => ['OUT_FOR_DELIVERY'],
            'OUT_FOR_DELIVERY' => ['DELIVERED'],
            'DELIVERED' => ['RETURN_REQUESTED'],
            'RETURN_REQUESTED' => ['RETURN_ACCEPTED', 'RETURN_REJECTED'],
            'RETURN_ACCEPTED' => ['RETURNED'],
            'RETURN_REJECTED' => [],
            'CANCELLED' => [],
            'RETURNED' => [],
        ];

        if (!in_array($next->value, $allowed[$current->value] ?? [], true)) {
            throw new \InvalidArgumentException(
                "Order status cannot change from {$current->value} to {$next->value}."
            );
        }
    }
}
