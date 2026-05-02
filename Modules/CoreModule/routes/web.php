<?php

use Illuminate\Support\Facades\Route;
use Modules\CoreModule\app\Http\Controllers\TenantController;

/*
|--------------------------------------------------------------------------
| Web Routes for CoreModule
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your module. These
| routes are loaded by the RouteServiceProvider within the module.
|
*/

Route::get('/', function () {
    return view('coremodule::welcome');
})->name('core.home');

Route::middleware(['web', 'auth', 'tenant'])->group(function () {
    Route::get('/dashboard', function () {
        return view('coremodule::dashboard');
    })->name('dashboard');

    // // Tenant Details CRUD Routes
    // Route::resource('tenants', TenantController::class)
    //     ->names('tenants')
    //     ->parameters(['tenants' => 'tenant']); // Use 'tenant' as route parameter name
});
