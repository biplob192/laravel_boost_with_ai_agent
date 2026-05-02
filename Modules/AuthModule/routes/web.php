<?php

use Illuminate\Support\Facades\Route;
use Modules\AuthModule\app\Http\Controllers\AuthModuleController;
use Modules\AuthModule\app\Http\Controllers\LoginController;

/*
|--------------------------------------------------------------------------
| Web Routes for AuthModule
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your module. These
| routes are loaded by the RouteServiceProvider within the module.
|
*/

// Public routes (no authentication required)
Route::middleware('web')->group(function () {
    // Login routes
    Route::get('login', [LoginController::class, 'showLoginForm'])->name('auth.login.form');
    Route::get('login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('login', [LoginController::class, 'login'])->name('auth.login');
    Route::post('logout', [LoginController::class, 'logout'])->name('auth.logout');

    Route::get('register', function () {
        return 'Register page';
    })->name('register');
});

// Protected routes (require authentication)
Route::middleware(['auth', 'verified'])->group(function () {
    Route::resource('authmodules', AuthModuleController::class)->names('authmodule');
});
