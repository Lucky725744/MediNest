<?php

namespace App\Modules\Orders\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Helpers\ApiResponse;
use App\Modules\Orders\Services\OrderService;
use App\Modules\Orders\Resources\OrderResource;
use App\Modules\Orders\Requests\UpdateOrderStatusRequest;
use App\Modules\Orders\Requests\StoreOrderRequest;
use App\Modules\Orders\Enums\OrderStatus;

class OrderController extends Controller
{
    public function __construct(protected OrderService $orderService) {}

    public function index(Request $request)
    {
        $orders = $this->orderService->getAllOrders(
            min(max((int) $request->query('per_page', 15), 1), 100),
            $request->only(['search', 'status', 'payment_status'])
        );

        return ApiResponse::success([
            'items' => OrderResource::collection($orders->getCollection())->resolve(),
            'pagination' => [
                'current_page' => $orders->currentPage(),
                'per_page' => $orders->perPage(),
                'total' => $orders->total(),
                'last_page' => $orders->lastPage(),
                'from' => $orders->firstItem(),
                'to' => $orders->lastItem(),
            ],
        ], 'Orders fetched successfully.');
    }

    public function store(StoreOrderRequest $request)
    {
        $order = $this->orderService->createOrder($request->validated());

        return ApiResponse::success(
            new OrderResource($order),
            'Order created successfully.',
            201
        );
    }

    public function show(int $id)
    {
        $order = $this->orderService->getOrderById($id);
        if (!$order) return ApiResponse::error('Order not found.', 404);

        return ApiResponse::success(new OrderResource($order), 'Order fetched successfully.');
    }

    public function updateStatus(UpdateOrderStatusRequest $request, int $id)
    {
        $order = $this->orderService->updateOrderStatus(
            $id,
            OrderStatus::from($request->validated('status'))
        );

        return ApiResponse::success(
            new OrderResource($order),
            'Order status updated successfully.'
        );
    }
}
