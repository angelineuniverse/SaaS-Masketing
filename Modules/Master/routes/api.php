<?php

use Illuminate\Support\Facades\Route;
use Modules\Master\Http\Controllers\CompanyController;

Route::prefix('v1/master')->group(function () {
    Route::apiResource('company', CompanyController::class);
});

// Route::middleware(['auth:sanctum'])->prefix('v1')->group(function () {
//     Route::apiResource('masters', MasterController::class)->names('master');
// });
