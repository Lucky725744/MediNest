<?php

namespace App\Modules\Categories\Repositories;

use App\Modules\Categories\Models\Category;
use App\Modules\Categories\Repositories\Contracts\CategoryRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class CategoryRepository implements CategoryRepositoryInterface
{
    public function paginate(int $perPage = 15): LengthAwarePaginator
    {
        return Category::with('parent', 'children')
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
        return (bool) Category::findOrFail($id)->delete();
    }
}