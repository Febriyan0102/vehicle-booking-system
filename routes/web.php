<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DriverController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\VehicleController;
use App\Http\Middleware\RoleMiddleware;
use Illuminate\Support\Facades\Route;

/* ─── Auth ─── */
Route::get('/login',  [LoginController::class, 'showLoginForm'])
    ->name('login')
    ->middleware('guest');
Route::post('/login', [LoginController::class, 'login'])->middleware('guest');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

/* ─── Authenticated ─── */
Route::middleware('auth')->group(function () {

    /* Dashboard */
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    /* Bookings */
    Route::resource('bookings', BookingController::class)->except(['edit','update']);
    Route::post('bookings/{booking}/approval', [BookingController::class, 'approvalAction'])
         ->name('bookings.approval');

    /* Reports */
    Route::get('/reports',        [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/export', [ReportController::class, 'export'])->name('reports.export');

    /* Admin */
    Route::middleware([RoleMiddleware::class.':admin'])->group(function () {
        Route::resource('vehicles', VehicleController::class);
        Route::resource('drivers',  DriverController::class);
        Route::resource('users',    UserController::class);
        Route::get('/activity-logs', [ActivityLogController::class, 'index'])
             ->name('activity-logs.index');
    });
});