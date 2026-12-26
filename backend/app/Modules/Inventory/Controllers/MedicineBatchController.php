<?php

namespace App\Modules\Inventory\Controllers;

use App\Http\Controllers\Controller;
use App\Helpers\ApiResponse;
use Illuminate\Http\Request;
use App\Modules\Inventory\Services\MedicineBatchService;
use App\Modules\Inventory\Requests\StoreMedicineBatchRequest;
use App\Modules\Inventory\Requests\UpdateMedicineBatchRequest;
use App\Modules\Inventory\Resources\MedicineBatchResource;

class MedicineBatchController extends Controller
{
    public function __construct(protected MedicineBatchService $medicineBatchService) {}

    public function index(Request $request)
    {
        $batches = $this->medicineBatchService->getAllBatches(
            min(max((int) $request->query('per_page', 15), 1), 100),
            $request->only(['search', 'medicine_id', 'is_active'])
        );

        return ApiResponse::success([
            'items' => MedicineBatchResource::collection($batches->getCollection())->resolve(),
            'pagination' => [
                'current_page' => $batches->currentPage(),
                'per_page' => $batches->perPage(),
                'total' => $batches->total(),
                'last_page' => $batches->lastPage(),
                'from' => $batches->firstItem(),
                'to' => $batches->lastItem(),
            ],
        ], 'Medicine batches fetched successfully');
    }

    public function store(StoreMedicineBatchRequest $request)
    {
        $batch = $this->medicineBatchService->createBatch($request->validated());

        return ApiResponse::success(
            new MedicineBatchResource($batch),
            'Medicine batch created successfully',
            201
        );
    }

    public function show(int $id)
    {
        $batch = $this->medicineBatchService->getBatchById($id);

        if (!$batch) {
            return ApiResponse::error('Medicine batch not found', 404);
        }

        return ApiResponse::success(
            new MedicineBatchResource($batch),
            'Medicine batch fetched successfully'
        );
    }

    public function update(UpdateMedicineBatchRequest $request, int $id)
    {
        $batch = $this->medicineBatchService->updateBatch($id, $request->validated());

        return ApiResponse::success(
            new MedicineBatchResource($batch),
            'Medicine batch updated successfully'
        );
    }

    public function destroy(int $id)
    {
        $this->medicineBatchService->deleteBatch($id);

        return ApiResponse::success(null, 'Medicine batch deleted successfully');
    }
}
