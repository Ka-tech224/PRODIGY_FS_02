<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\EmployeeController;
use Illuminate\Support\Facades\Route;

/*
| Home: /dashboard is protected, so a guest is bounced on to /login
| and a signed-in administrator lands on the dashboard.
*/
Route::redirect('/', '/dashboard');

/*
| Guest-only routes. There is deliberately NO registration route:
| administrators are created with `php artisan admin:create`.
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');

    Route::post('/login', [LoginController::class, 'store'])
        ->middleware('throttle:20,1') // coarse per-IP limit; the strict per-email limit is in LoginRequest
        ->name('login.store');
});

/*
| Authenticated-only routes.
| Every employee and department route goes inside this group.
*/
Route::middleware('auth')->group(function () {
    Route::view('/dashboard', 'dashboard')->name('dashboard');

    Route::post('/logout', [LogoutController::class, 'destroy'])->name('logout');

    Route::resource('departments', DepartmentController::class);
    Route::resource('employees', EmployeeController::class);

    // Future: employee resource routes go here.
});