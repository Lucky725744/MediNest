<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Modules\Roles\Repositories\RoleRepository;
use App\Modules\Roles\Repositories\PermissionRepository;
use App\Modules\Roles\Repositories\Contracts\RoleRepositoryInterface;
use App\Modules\Roles\Repositories\Contracts\PermissionRepositoryInterface;
use App\Modules\Users\Repositories\UserRepository;
use App\Modules\Users\Repositories\Contracts\UserRepositoryInterface;
use App\Modules\Categories\Repositories\CategoryRepository;
use App\Modules\Categories\Repositories\Contracts\CategoryRepositoryInterface;
use App\Modules\Medicines\Repositories\MedicineRepository;
use App\Modules\Medicines\Repositories\Contracts\MedicineRepositoryInterface;
use App\Modules\Inventory\Repositories\MedicineBatchRepository;
use App\Modules\Inventory\Repositories\Contracts\MedicineBatchRepositoryInterface;
use App\Modules\Inventory\Repositories\StockMovementRepository;
use App\Modules\Inventory\Repositories\Contracts\StockMovementRepositoryInterface;
use App\Modules\Orders\Repositories\Contracts\OrderRepositoryInterface;
use App\Modules\Orders\Repositories\OrderRepository;
use App\Modules\ShippingAddresses\Repositories\Contracts\ShippingAddressRepositoryInterface;
use App\Modules\ShippingAddresses\Repositories\ShippingAddressRepository;

class RepositoryServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(RoleRepositoryInterface::class, RoleRepository::class);
        $this->app->bind(PermissionRepositoryInterface::class, PermissionRepository::class);
        $this->app->bind(UserRepositoryInterface::class, UserRepository::class);
        $this->app->bind(CategoryRepositoryInterface::class, CategoryRepository::class);
        $this->app->bind(MedicineRepositoryInterface::class, MedicineRepository::class);
        $this->app->bind(MedicineBatchRepositoryInterface::class, MedicineBatchRepository::class);
        $this->app->bind(StockMovementRepositoryInterface::class, StockMovementRepository::class);
        $this->app->bind(OrderRepositoryInterface::class, OrderRepository::class);
        $this->app->bind(ShippingAddressRepositoryInterface::class, ShippingAddressRepository::class);
    }
}