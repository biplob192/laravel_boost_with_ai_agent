<?php

use Illuminate\Support\Facades\Route;
use Modules\CoreModule\app\Http\Controllers\TenantController;

// Route::get('/', function () {
//     return view('welcome');
// });

foreach (config('tenancy.central_domains') as $domain) {
    Route::domain($domain)->group(function () {

        Route::get('/', function () {
            return view('welcome');
        });

        Route::get('/dashboard', function () {
            return view('admin.dashboard');
        })->name('admin.dashboard');

        // Tenant Details CRUD Routes
        Route::resource('tenants', TenantController::class)
            ->names('tenants')
            ->parameters(['tenants' => 'tenant']); // Use 'tenant' as route parameter name
    });
}
