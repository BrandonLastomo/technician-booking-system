<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserWebController;
use App\Http\Controllers\TechnicianWebController;

/*
|--------------------------------------------------------------------------
| AUTH (Guest only)
|--------------------------------------------------------------------------
*/
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);

/*
|--------------------------------------------------------------------------
| LOGOUT
|--------------------------------------------------------------------------
*/
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');


/*
|--------------------------------------------------------------------------
| USER ROUTES
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {

    // User welcome / dashboard
    Route::get('/', [UserWebController::class, 'home'])->name('home');

    // Technician list by category
    Route::get('/technicians/{category}', [UserWebController::class, 'technicians'])->name('user.technicians');

    // Booking page
    Route::get('/book/{technician}', [UserWebController::class, 'showBookingForm'])->name('user.booking.form');
    Route::post('/book', [UserWebController::class, 'storeBooking'])->name('user.booking.store');

    // Booking history
    Route::get('/history', [UserWebController::class, 'history'])->name('user.history');

    // Booking detail
    Route::get('/history/{booking}', [UserWebController::class, 'showBooking'])->name('user.history.show');
});


/*
|--------------------------------------------------------------------------
| TECHNICIAN ROUTES
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    // Technician Dashboard (list order)
    Route::get('/technician/dashboard', [TechnicianWebController::class, 'dashboard'])
        ->name('technician.dashboard');

    // Show order details
    Route::get('/technician/booking/{booking}', [TechnicianWebController::class, 'show'])
        ->name('technician.booking.show');

    // Accept booking
    Route::post('/technician/booking/{booking}/accept', [TechnicianWebController::class, 'accept'])
        ->name('technician.booking.accept');

    // Reject booking
    Route::post('/technician/booking/{booking}/reject', [TechnicianWebController::class, 'reject'])
        ->name('technician.booking.reject');
});
