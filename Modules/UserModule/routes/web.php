<?php

use Illuminate\Support\Facades\Route;
use Modules\UserModule\app\Http\Controllers\DesignationController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your module. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::middleware(['web', 'auth', 'tenant'])->group(function () {
    // Designation Management
    Route::resource('designations', DesignationController::class)->except('show');
    Route::get('designations/{designation}', [DesignationController::class, 'show'])->name('designations.show');
});
