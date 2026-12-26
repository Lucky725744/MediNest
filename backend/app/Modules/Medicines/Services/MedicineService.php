<?php
namespace App\Modules\Medicines\Services;
use App\Modules\Medicines\Models\Medicine;
use App\Modules\Medicines\Repositories\Contracts\MedicineRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class MedicineService
{
    public function __construct(protected MedicineRepositoryInterface $medicineRepository) {}

    public function getAllMedicines(int $perPage = 15, array $filters = []): LengthAwarePaginator
    {
        return $this->medicineRepository->paginate($perPage, $filters);
    }

    public function getMedicineById(int $id): ?Medicine
    {
        return $this->medicineRepository->findById($id);
    }

    public function createMedicine(array $data): Medicine
    {
        $data['slug'] = str()->slug($data['name']);
        return $this->medicineRepository->create($data);
    }

    public function updateMedicine(int $id, array $data): Medicine
    {
        if (isset($data['name'])) $data['slug'] = str()->slug($data['name']);
        return $this->medicineRepository->update($id, $data);
    }

    public function deleteMedicine(int $id): bool
    {
        return $this->medicineRepository->delete($id);
    }

    public function getActiveMedicines()
    {
        return $this->medicineRepository->all();
    }
}
