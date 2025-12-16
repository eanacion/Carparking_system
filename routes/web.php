<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\ParkingSlotController;
use App\Http\Controllers\SystemParameterController;
use App\Http\Controllers\Auth\AdminAuthController;

/*
|--------------------------------------------------------------------------
| Public / Welcome
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
})->name('home');

/*
|--------------------------------------------------------------------------
| ADMIN AUTHENTICATION ROUTES
|--------------------------------------------------------------------------
| Parking administrator must log in.
| Normal users do NOT log in.
|--------------------------------------------------------------------------
*/

// Show admin login form
Route::get('/admin/login', [AdminAuthController::class, 'showLoginForm'])
    ->name('admin.login');

// Handle login submission
Route::post('/admin/login', [AdminAuthController::class, 'login'])
    ->name('admin.login.submit');

// Handle logout
Route::post('/admin/logout', [AdminAuthController::class, 'logout'])
    ->name('admin.logout');

/*
|--------------------------------------------------------------------------
| USER / DRIVER – Reservations (NO LOGIN REQUIRED)
|--------------------------------------------------------------------------
*/

Route::get('/reservations', [ReservationController::class, 'index'])
    ->name('reservations.index');

Route::get('/reservations/create', [ReservationController::class, 'create'])
    ->name('reservations.create');

Route::post('/reservations', [ReservationController::class, 'store'])
    ->name('reservations.store');

Route::get('/reservations/success', [ReservationController::class, 'success'])
    ->name('reservations.success');

Route::get('/reservations/{reservation}/edit', [ReservationController::class, 'edit'])
    ->name('reservations.edit');

Route::put('/reservations/{reservation}', [ReservationController::class, 'update'])
    ->name('reservations.update');

Route::delete('/reservations/{reservation}', [ReservationController::class, 'cancel'])
    ->name('reservations.cancel');

/*
|--------------------------------------------------------------------------
| ADMIN AREA — SLOTS & SYSTEM PARAMETERS
|--------------------------------------------------------------------------
| These routes REQUIRE admin login.
|--------------------------------------------------------------------------
*/

Route::middleware('admin')->group(function () {

    // Admin dashboard
    Route::get('/admin', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');

    // Parking slots management
    Route::get('/parking-slots', [ParkingSlotController::class, 'index'])
        ->name('parking-slots.index');

    Route::get('/parking-slots/create', [ParkingSlotController::class, 'create'])
        ->name('parking-slots.create');

    Route::post('/parking-slots', [ParkingSlotController::class, 'store'])
        ->name('parking-slots.store');

    Route::get('/parking-slots/{parkingSlot}/edit', [ParkingSlotController::class, 'edit'])
        ->name('parking-slots.edit');

    Route::put('/parking-slots/{parkingSlot}', [ParkingSlotController::class, 'update'])
        ->name('parking-slots.update');

    Route::delete('/parking-slots/{parkingSlot}', [ParkingSlotController::class, 'destroy'])
        ->name('parking-slots.destroy');

    Route::get('/parking-slots/{parkingSlot}/reservations', [
        ParkingSlotController::class,
        'reservations'
    ])->name('parking-slots.reservations');

    // System parameters
    Route::get('/system-parameters', [SystemParameterController::class, 'edit'])
        ->name('system-parameters.edit');

    Route::put('/system-parameters', [SystemParameterController::class, 'update'])
        ->name('system-parameters.update');

    // Admin logout
    Route::post('/admin/logout', [AdminAuthController::class, 'logout'])
        ->name('admin.logout');

});
