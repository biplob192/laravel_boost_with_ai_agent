<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes for AcademicModule
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your module. These
| routes are loaded by the RouteServiceProvider within the module.
|
*/

Route::middleware(['web', 'auth', 'tenant'])->group(function () {
    // Academic management routes will be added here
    Route::get('/academic/dashboard', function () {
        return view('academicmodule::dashboard');
    })->name('academic.dashboard');
});
