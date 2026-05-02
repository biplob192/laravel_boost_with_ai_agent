<?php

use Illuminate\Support\Facades\Route;
use Modules\AuthModule\app\Http\Controllers\AuthModuleController;

Route::middleware(['auth:sanctum'])->prefix('v1')->group(function () {
    Route::apiResource('authmodules', AuthModuleController::class)->names('authmodule');
});
