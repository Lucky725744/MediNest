<?php

use Illuminate\Support\Facades\Route;
use App\Modules\Roles\Controllers\RoleController;
use App\Modules\Roles\Controllers\PermissionController;

Route::prefix('v1')->group(function () {

    //Route::middleware('auth:sanctum')->group(function () {

        Route::apiResource('roles', RoleController::class);

        Route::apiResource('permissions', PermissionController::class);

   // });

});