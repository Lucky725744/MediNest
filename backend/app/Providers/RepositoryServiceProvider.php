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

class RepositoryServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(RoleRepositoryInterface::class, RoleRepository::class);
        $this->app->bind(PermissionRepositoryInterface::class, PermissionRepository::class);
        $this->app->bind(UserRepositoryInterface::class, UserRepository::class);
        $this->app->bind(CategoryRepositoryInterface::class, CategoryRepository::class);
        $this->app->bind(MedicineRepositoryInterface::class, MedicineRepository::class);
    }
}