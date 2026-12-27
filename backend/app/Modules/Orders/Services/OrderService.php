<?php

namespace App\Modules\Orders\Services;

use App\Modules\Orders\Models\Order;
use App\Modules\Orders\Enums\OrderStatus;
use App\Modules\Orders\Enums\PaymentStatus;
use App\Modules\Orders\Repositories\Contracts\OrderRepositoryInterface;
use App\Modules\Inventory\Models\MedicineBatch;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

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

    public function createOrder(array $data): Order
    {
        return DB::transaction(function () use ($data) {
            $items = $this->prepareOrderItems($data['items']);
            $subtotal = collect($items)->sum('total_amount');

            $order = $this->orderRepository->create([
                'order_number' => 'ORD-' . strtoupper(Str::random(10)),
                'user_id' => $data['user_id'],
                'status' => OrderStatus::PENDING,
                'payment_status' => PaymentStatus::PENDING,
                'payment_method' => $data['payment_method'],
                'subtotal' => $subtotal,
                'discount' => 0,
                'shipping_charge' => 0,
                'tax_amount' => 0,
                'total_amount' => $subtotal,
                'shipping_name' => $data['shipping_name'],
                'shipping_phone' => $data['shipping_phone'],
                'shipping_email' => $data['shipping_email'] ?? null,
                'shipping_address_line1' => $data['shipping_address_line1'],
                'shipping_address_line2' => $data['shipping_address_line2'] ?? null,
                'shipping_city' => $data['shipping_city'],
                'shipping_state' => $data['shipping_state'],
                'shipping_postal_code' => $data['shipping_postal_code'],
                'shipping_country' => $data['shipping_country'],
                'notes' => $data['notes'] ?? null,
                'placed_at' => now(),
            ]);

            foreach ($items as $item) {
                $order->items()->create($item);
                $this->deductStock($item, $order);
            }

            return $order->load(['user', 'items.medicine', 'items.medicineBatch']);
        });
    }

    private function prepareOrderItems(array $items): array
    {
        $orderItems = [];
        $quantities = collect($items)
            ->groupBy('medicine_id')
            ->map(fn ($items) => $items->sum('quantity'));

        foreach ($quantities as $medicineId => $requiredQuantity) {
            $batches = MedicineBatch::with('medicine')
                ->where('medicine_id', $medicineId)
                ->where('is_active', true)
                ->whereDate('expiry_date', '>=', today())
                ->where('quantity', '>', 0)
                ->orderBy('expiry_date')
                ->orderBy('id')
                ->lockForUpdate()
                ->get();

            $available = $batches->sum('quantity');

            if ($available < $requiredQuantity) {
                $medicineName = $batches->first()?->medicine?->name ?? "Medicine ID {$medicineId}";

                throw ValidationException::withMessages([
                    'items' => "Insufficient stock for {$medicineName}.",
                ]);
            }

            $remaining = $requiredQuantity;

            foreach ($batches as $batch) {
                if ($remaining <= 0) {
                    break;
                }

                $quantity = min($remaining, $batch->quantity);
                $price = (float) $batch->selling_price;

                $orderItems[] = [
                    'medicine_id' => $batch->medicine_id,
                    'medicine_batch_id' => $batch->id,
                    'medicine_name' => $batch->medicine->name,
                    'batch_number' => $batch->batch_number,
                    'quantity' => $quantity,
                    'mrp' => $batch->mrp,
                    'selling_price' => $price,
                    'discount' => 0,
                    'tax_amount' => 0,
                    'total_amount' => round($price * $quantity, 2),
                ];

                $remaining -= $quantity;
            }
        }

        return $orderItems;
    }

    private function deductStock(array $item, Order $order): void
    {
        $batch = MedicineBatch::findOrFail($item['medicine_batch_id']);

        $batch->decrement('quantity', $item['quantity']);

        $batch->stockMovements()->create([
            'type' => 'OUT',
            'quantity' => $item['quantity'],
            'reference_type' => 'ORDER',
            'reference_id' => $order->id,
            'notes' => "Stock deducted for order {$order->order_number}",
            'created_by' => auth()->id(),
        ]);
    }

    public function updateOrderStatus(int $id, OrderStatus $status): Order
    {
        $order = $this->orderRepository->findById($id);

        if (!$order) {
            throw new ModelNotFoundException();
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
