<?php

use App\Http\Controllers\PagesController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;
use RonasIT\AutoDoc\Http\Controllers\AutoDocController;

Route::get('/', [PagesController::class, 'home'])->name('home');
Route::get('/login', [PagesController::class, 'login'])->name('login')->middleware('guest');

Route::middleware('web')->group(function () {
    Route::post('/login', [AuthController::class, 'login'])->name('login');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

Route::middleware('auth')->group(function () {
    Route::get('/companies', [PagesController::class, 'companies'])->name('companies');
    Route::get('/companies/{id}', [PagesController::class, 'companyDetail'])->name('company.detail');
    Route::get('/employees', [PagesController::class, 'employees'])->name('employees');
    Route::get('/employees/{id}', [PagesController::class, 'employeeDetail'])->name('employee.detail');
});

Route::get('/swagger-documentation', [AutoDocController::class, 'index'])->middleware(['auth', 'admin.only']);
