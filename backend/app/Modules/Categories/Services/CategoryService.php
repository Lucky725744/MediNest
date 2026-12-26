<?php

namespace App\Modules\Categories\Services;

use App\Modules\Categories\Models\Category;
use App\Modules\Categories\Repositories\Contracts\CategoryRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class CategoryService
{
    public function __construct(
        protected CategoryRepositoryInterface $categoryRepository
    ) {}

    public function getAllCategories(int $perPage = 15, array $filters = []): LengthAwarePaginator
    {
        return $this->categoryRepository->paginate($perPage, $filters);
    }

    public function getCategoryById(int $id): ?Category
    {
        return $this->categoryRepository->findById($id);
    }

    public function createCategory(array $data): Category
    {
        $data['slug'] = str()->slug($data['name']);

        return $this->categoryRepository->create($data);
    }

    public function updateCategory(int $id, array $data): Category
    {
        if (isset($data['name'])) {
            $data['slug'] = str()->slug($data['name']);
        }

        return $this->categoryRepository->update($id, $data);
    }

    public function deleteCategory(int $id): bool
    {
        return $this->categoryRepository->delete($id);
    }
}