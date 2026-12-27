<?php

use App\Modules\Auth\Controllers\AuthController;
use App\Modules\Users\Controllers\UserController;
use App\Modules\Roles\Controllers\RoleController;
use App\Modules\Roles\Controllers\PermissionController;
use App\Modules\Categories\Controllers\CategoryController;
use App\Modules\Medicines\Controllers\MedicineController;
use App\Modules\Inventory\Controllers\MedicineBatchController;
use App\Modules\Inventory\Controllers\StockMovementController;
use App\Modules\Orders\Controllers\OrderController;
use App\Modules\ShippingAddresses\Controllers\ShippingAddressController;

use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {

    Route::prefix('auth')->group(function () {
        Route::post('register', [AuthController::class, 'register']);
        Route::post('login', [AuthController::class, 'login']);

        Route::middleware('auth:sanctum')->group(function () {
            Route::post('logout', [AuthController::class, 'logout']);
            Route::get('me', [AuthController::class, 'me']);
        });
    });

    Route::middleware('auth:sanctum')->group(function () {
        Route::apiResource('roles', RoleController::class);
        Route::apiResource('permissions', PermissionController::class);
        Route::apiResource('users', UserController::class);
        Route::apiResource('categories', CategoryController::class);
        Route::post('categories/upload-image', [CategoryController::class, 'uploadImage']);
        Route::apiResource('medicines', MedicineController::class);
        Route::apiResource('medicine-batches', MedicineBatchController::class);
        Route::apiResource('orders', OrderController::class)->only(['index', 'show','store']);
        Route::patch('orders/{id}/status', [OrderController::class, 'updateStatus']);
        Route::apiResource('shipping-addresses', ShippingAddressController::class);
        Route::get('users/{userId}/shipping-addresses', [ShippingAddressController::class, 'byUser']);
        
        Route::prefix('stock-movements')->group(function () {
            Route::get('/', [StockMovementController::class, 'index']);
            Route::get('/{id}', [StockMovementController::class, 'show']);
            Route::post('/stock-in', [StockMovementController::class, 'stockIn']);
            Route::post('/stock-out', [StockMovementController::class, 'stockOut']);
            Route::post('/adjust', [StockMovementController::class, 'adjust']);
        });
    });
});