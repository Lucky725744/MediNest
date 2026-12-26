<?php

namespace App\Modules\Categories\Controllers;

use App\Http\Controllers\Controller;
use App\Helpers\ApiResponse;
use Illuminate\Http\Request;
use App\Modules\Categories\Services\CategoryService;
use App\Modules\Categories\Resources\CategoryResource;
use App\Modules\Categories\Requests\StoreCategoryRequest;
use App\Modules\Categories\Requests\UpdateCategoryRequest;

class CategoryController extends Controller
{
    public function __construct(protected CategoryService $categoryService) {}

    public function index(Request $request)
    {
        $categories = $this->categoryService->getAllCategories(
            min(max((int) $request->query('per_page', 15), 1), 100),
            $request->only(['search', 'is_active'])
        );

        return ApiResponse::success([
            'items' => CategoryResource::collection($categories->getCollection())->resolve(),
            'pagination' => [
                'current_page' => $categories->currentPage(),
                'per_page' => $categories->perPage(),
                'total' => $categories->total(),
                'last_page' => $categories->lastPage(),
                'from' => $categories->firstItem(),
                'to' => $categories->lastItem(),
            ],
        ], 'Categories fetched successfully');
    }

    public function store(StoreCategoryRequest $request)
    {
        $category = $this->categoryService->createCategory($request->validated());

        return ApiResponse::success(
            (new CategoryResource($category))->resolve(),
            'Category created successfully',
            201
        );
    }

    public function show(int $id)
    {
        $category = $this->categoryService->getCategoryById($id);

        if (!$category) {
            return ApiResponse::error('Category not found', 404);
        }

        return ApiResponse::success(
            (new CategoryResource($category))->resolve(),
            'Category fetched successfully'
        );
    }

    public function update(UpdateCategoryRequest $request, int $id)
    {
        $category = $this->categoryService->updateCategory($id, $request->validated());

        return ApiResponse::success(
            (new CategoryResource($category))->resolve(),
            'Category updated successfully'
        );
    }

    public function destroy(int $id)
    {
        $this->categoryService->deleteCategory($id);

        return ApiResponse::success(null, 'Category deleted successfully');
    }


    public function uploadImage(Request $request)
    {
        $request->validate(['image' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048']);
        $path = $request->file('image')->store('categories', 'public');
        return ApiResponse::success(['image' => $path], 'Image uploaded successfully.');
    }

}