<?php

use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\SanctionController;
use App\Http\Controllers\UserManagementController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn() => view('landing-page'));

Route::get('/register', [RegisterController::class, 'index'])->name('register');
Route::post('/register', [RegisterController::class, 'store']);

Route::get('/login', [LoginController::class, 'index'])->name('login');
Route::post('/login', [LoginController::class, 'store'])->name('login.store');

Route::middleware('auth')->group(function () {

    // DASHBOARD
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // LOGOUT
    Route::post('/logout', [LoginController::class, 'logout'])
        ->name('logout');

    // ADMIN ONLY: USER ACCOUNT MANAGEMENT
    Route::middleware('role:admin')->group(function () {
        Route::resource('users', UserManagementController::class)
            ->except(['show']);
    });

    // ADMIN AND OFFICER: EVENTS
    Route::middleware('role:admin,officer')->group(function () {
        Route::resource('events', EventController::class);
    });

    // ADMIN AND OFFICER: ATTENDANCE
    Route::middleware('role:admin,officer')->group(function () {
        Route::resource('attendance', AttendanceController::class)
            ->except(['show']);
    });

    // ADMIN ONLY: SANCTIONS
    Route::middleware('role:admin')->group(function () {
        Route::resource('sanctions', SanctionController::class)
            ->except(['show']);
    });

    // ADMIN AND ADVISER: MONITORING
    Route::middleware('role:admin,adviser')->group(function () {

        Route::get('/monitoring/events', [EventController::class, 'index'])
            ->name('monitoring.events');

        Route::get('/monitoring/attendance', [AttendanceController::class, 'index'])
            ->name('monitoring.attendance');

        Route::get('/monitoring/sanctions', [SanctionController::class, 'index'])
            ->name('monitoring.sanctions');
    });
});
