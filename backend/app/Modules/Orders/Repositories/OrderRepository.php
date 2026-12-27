<?php

namespace App\Modules\Orders\Repositories;

use App\Modules\Orders\Enums\OrderStatus;
use App\Modules\Orders\Models\Order;
use App\Modules\Orders\Repositories\Contracts\OrderRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class OrderRepository implements OrderRepositoryInterface
{
    public function paginate(int $perPage = 15, array $filters = []): LengthAwarePaginator
    {
        return Order::with(['user', 'shippingAddress', 'items.medicine'])
            ->when($filters['search'] ?? null, fn($q, $search) =>
                $q->where(fn($query) =>
                    $query->where('order_number', 'like', "%{$search}%")
                        ->orWhereHas('user', fn($user) =>
                            $user->where('name', 'like', "%{$search}%")
                                ->orWhere('email', 'like', "%{$search}%")
                        )
                )
            )
            ->when($filters['status'] ?? null, fn($q, $status) => $q->where('status', $status))
            ->when($filters['payment_status'] ?? null, fn($q, $status) => $q->where('payment_status', $status))
            ->latest()
            ->paginate($perPage);
    }

    public function all(): Collection
    {
        return Order::with(['user', 'shippingAddress', 'items.medicine'])->latest()->get();
    }

    public function findById(int $id): ?Order
    {
        return Order::with([
            'user',
            'shippingAddress',
            'items.medicine',
            'items.medicineBatch'
        ])->find($id);
    }

    public function create(array $data): Order
    {
        return Order::create($data)->load(['user', 'shippingAddress', 'items.medicine']);
    }

    public function createItems(Order $order, array $items): void
    {
        $order->items()->createMany($items);
    }

    public function update(int $id, array $data): Order
    {
        $order = Order::findOrFail($id);
        $order->update($data);

        return $order->load(['user', 'shippingAddress', 'items.medicine']);
    }

    public function delete(int $id): bool
    {
        $order = Order::findOrFail($id);

        if ($order->items()->exists()) {
            throw new \Exception('Orders containing items cannot be deleted.');
        }

        return (bool) $order->delete();
    }

    public function updateStatus(int $id, OrderStatus $status): Order
    {
        $order = Order::findOrFail($id);
        $order->status = $status;
        $order->save();

        return $order->load(['user', 'shippingAddress', 'items.medicine']);
    }
}
