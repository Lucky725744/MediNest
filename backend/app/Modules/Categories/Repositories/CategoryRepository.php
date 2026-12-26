<?php

namespace App\Modules\Categories\Repositories;

use App\Modules\Categories\Models\Category;
use App\Modules\Categories\Repositories\Contracts\CategoryRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class CategoryRepository implements CategoryRepositoryInterface
{

    public function paginate(int $perPage = 15, array $filters = []): LengthAwarePaginator
    {
        return Category::with('parent')
            ->when($filters['search'] ?? null, fn($q, $search) => $q->where('name', 'like', "%{$search}%"))
            ->when(isset($filters['is_active']), fn($q) => $q->where('is_active', $filters['is_active']))
            ->orderBy('sort_order')
            ->latest()
            ->paginate($perPage);
    }


    public function all(): Collection
    {
        return Category::orderBy('sort_order')->get();
    }

    public function findById(int $id): ?Category
    {
        return Category::with('parent', 'children')->find($id);
    }

    public function create(array $data): Category
    {
        return Category::create($data);
    }

    public function update(int $id, array $data): Category
    {
        $category = Category::findOrFail($id);
        $category->update($data);

        return $category;
    }

    public function delete(int $id): bool
    {
        $category = Category::findOrFail($id);
        if ($category->children()->exists()) {
            throw new \Exception('Cannot delete category with subcategories.');
        }
        return (bool) $category->delete();
    }
}