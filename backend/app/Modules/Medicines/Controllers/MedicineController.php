<?php
namespace App\Modules\Medicines\Controllers;
use App\Http\Controllers\Controller;
use App\Helpers\ApiResponse;
use Illuminate\Http\Request;
use App\Modules\Medicines\Services\MedicineService;
use App\Modules\Medicines\Requests\StoreMedicineRequest;
use App\Modules\Medicines\Requests\UpdateMedicineRequest;
use App\Modules\Medicines\Resources\MedicineResource;

class MedicineController extends Controller
{
    public function __construct(protected MedicineService $medicineService) {}

    public function index(Request $request)
    {
        $medicines = $this->medicineService->getAllMedicines(
            min(max((int) $request->query('per_page', 15), 1), 100),
            $request->only(['search', 'category_id', 'is_active'])
        );

        return ApiResponse::success([
            'items' => MedicineResource::collection($medicines->getCollection())->resolve(),
            'pagination' => [
                'current_page' => $medicines->currentPage(),
                'per_page' => $medicines->perPage(),
                'total' => $medicines->total(),
                'last_page' => $medicines->lastPage(),
                'from' => $medicines->firstItem(),
                'to' => $medicines->lastItem(),
            ],
        ], 'Medicines fetched successfully');
    }

    public function store(StoreMedicineRequest $request)
    {
        $medicine = $this->medicineService->createMedicine($request->validated());
        return ApiResponse::success(new MedicineResource($medicine), 'Medicine created successfully', 201);
    }

    public function show(int $id)
    {
        $medicine = $this->medicineService->getMedicineById($id);
        if (!$medicine) return ApiResponse::error('Medicine not found', 404);
        return ApiResponse::success(new MedicineResource($medicine), 'Medicine fetched successfully');
    }

    public function update(UpdateMedicineRequest $request, int $id)
    {
        $medicine = $this->medicineService->updateMedicine($id, $request->validated());
        return ApiResponse::success(new MedicineResource($medicine), 'Medicine updated successfully');
    }

    public function destroy(int $id)
    {
        $this->medicineService->deleteMedicine($id);
        return ApiResponse::success(null, 'Medicine deleted successfully');
    }
}
