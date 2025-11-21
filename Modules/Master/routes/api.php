<?php

use Illuminate\Support\Facades\Route;
use Modules\Master\Http\Controllers\CompanyController;
use Modules\Master\Http\Controllers\MenuRoleController;
use Modules\Master\Http\Controllers\RolePermissionController;
use Modules\Master\Http\Controllers\RolePermissionDetailController;

Route::prefix('v1/master')->group(function () {
    Route::apiResource('company', CompanyController::class);
    Route::middleware(['auth:sanctum'])->group(function () {
        Route::apiResource('permission', RolePermissionController::class);
        Route::apiResource('permission/detail', RolePermissionDetailController::class);
        Route::apiResource('role', MenuRoleController::class);
    });
});

// Route::middleware(['auth:sanctum'])->prefix('v1')->group(function () {
//     Route::apiResource('masters', MasterController::class)->names('master');
// });
