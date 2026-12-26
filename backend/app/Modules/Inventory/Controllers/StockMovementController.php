<?php

namespace App\Modules\Inventory\Controllers;

use App\Http\Controllers\Controller;
use App\Helpers\ApiResponse;
use Illuminate\Http\Request;
use App\Modules\Inventory\Services\StockMovementService;
use App\Modules\Inventory\Requests\StockInRequest;
use App\Modules\Inventory\Requests\StockOutRequest;
use App\Modules\Inventory\Requests\StockAdjustmentRequest;
use App\Modules\Inventory\Resources\StockMovementResource;

class StockMovementController extends Controller
{
    public function __construct(protected StockMovementService $stockMovementService) {}

    public function index(Request $request)
    {
        $movements = $this->stockMovementService->getAllMovements(
            min(max((int) $request->query('per_page', 15), 1), 100),
            $request->only(['search', 'medicine_batch_id', 'type'])
        );

        return ApiResponse::success([
            'items' => StockMovementResource::collection($movements->getCollection())->resolve(),
            'pagination' => [
                'current_page' => $movements->currentPage(),
                'per_page' => $movements->perPage(),
                'total' => $movements->total(),
                'last_page' => $movements->lastPage(),
                'from' => $movements->firstItem(),
                'to' => $movements->lastItem(),
            ],
        ], 'Stock movements fetched successfully');
    }

    public function show(int $id)
    {
        $movement = $this->stockMovementService->getMovementById($id);

        if (!$movement) {
            return ApiResponse::error('Stock movement not found', 404);
        }

        return ApiResponse::success(
            new StockMovementResource($movement),
            'Stock movement fetched successfully'
        );
    }

    public function stockIn(StockInRequest $request)
    {
        $movement = $this->stockMovementService->stockIn($request->validated());

        return ApiResponse::success(
            new StockMovementResource($movement),
            'Stock added successfully',
            201
        );
    }

    public function stockOut(StockOutRequest $request)
    {
        $movement = $this->stockMovementService->stockOut($request->validated());

        return ApiResponse::success(
            new StockMovementResource($movement),
            'Stock deducted successfully'
        );
    }

    public function adjust(StockAdjustmentRequest $request)
    {
        $movement = $this->stockMovementService->adjustStock($request->validated());

        return ApiResponse::success(
            new StockMovementResource($movement),
            'Stock adjusted successfully'
        );
    }
}
