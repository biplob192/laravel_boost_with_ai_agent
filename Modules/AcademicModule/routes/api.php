<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes for AcademicModule
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your module. These
| routes are loaded by the RouteServiceProvider within the module.
|
*/

Route::middleware(['api', 'auth:sanctum', 'tenant'])->group(function () {
    // API routes for academic management will be added here
});
