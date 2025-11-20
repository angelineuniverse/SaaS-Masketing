<?php

use Illuminate\Support\Facades\Route;
use Modules\Users\Http\Controllers\UsersController;

Route::prefix('v1')->group(function () {
    Route::prefix('users')->group(function () {
        Route::post('', [UsersController::class, 'store']);
        Route::post('login', [UsersController::class, 'login']);
        Route::middleware(['auth:sanctum'])->group(function () {
            Route::get('', [UsersController::class, 'index']);
            Route::post('{id}', [UsersController::class, 'update']);
        });
    });
});
