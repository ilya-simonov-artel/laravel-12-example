<?php

use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::prefix('api')->middleware(['web', 'auth_group'])->group(function () {
    Route::controller(UserController::class)->group(function () {
        Route::put('users/{id}', 'update');
        Route::get('users/{id}', 'get');
        Route::get('users', 'search');
        Route::get('profile', 'profile');
        Route::put('profile', 'updateProfile');
    });

    Route::controller(CompanyController::class)->group(function () {
        Route::post('companies', 'create');
        Route::put('companies/{id}', 'update');
        Route::delete('companies/{id}', 'delete');
        Route::get('companies/{id}', 'get');
        Route::get('companies', 'search');
    });

    Route::controller(EmployeeController::class)->group(function () {
        Route::post('employees', 'create');
        Route::put('employees/{id}', 'update');
        Route::delete('employees/{id}', 'delete');
        Route::get('employees/{id}', 'get');
        Route::get('employees', 'search');
    });
});
