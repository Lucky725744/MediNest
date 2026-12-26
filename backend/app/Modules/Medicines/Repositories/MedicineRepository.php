<?php
namespace App\Modules\Medicines\Repositories;
use App\Modules\Medicines\Models\Medicine;
use App\Modules\Medicines\Repositories\Contracts\MedicineRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class MedicineRepository implements MedicineRepositoryInterface
{
    public function paginate(int $perPage = 15, array $filters = []): LengthAwarePaginator
    {
        return Medicine::with('category')
            ->when($filters['search'] ?? null, fn($q, $search) => $q->where('name', 'like', "%{$search}%"))
            ->when(isset($filters['category_id']), fn($q) => $q->where('category_id', $filters['category_id']))
            ->when(isset($filters['is_active']), fn($q) => $q->where('is_active', $filters['is_active']))
            ->orderBy('sort_order')
            ->latest()
            ->paginate($perPage);
    }

    public function all(): Collection
    {
        return Medicine::where('is_active', true)->orderBy('name')->get();
    }

    public function findById(int $id): ?Medicine
    {
        return Medicine::with('category')->find($id);
    }

    public function create(array $data): Medicine
    {
        return Medicine::create($data)->load('category');
    }

    public function update(int $id, array $data): Medicine
    {
        $medicine = Medicine::findOrFail($id);
        $medicine->update($data);
        return $medicine->load('category');
    }

    public function delete(int $id): bool
    {
        return (bool) Medicine::findOrFail($id)->delete();
    }
}
