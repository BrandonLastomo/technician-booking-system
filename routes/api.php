<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\TechnicianController;
use App\Http\Controllers\Api\BookingController;
use App\Http\Controllers\Api\InvoiceController;

Route::post('/register',[AuthController::class,'register']);
Route::post('/login',[AuthController::class,'login']);

Route::get('/categories',[CategoryController::class,'index']);
Route::get('/technicians',[TechnicianController::class,'index']);
Route::get('/technicians/{id}',[TechnicianController::class,'show']);

Route::middleware('auth:sanctum')->group(function(){
    Route::post('/logout',[AuthController::class,'logout']);

    // bookings
    Route::post('/bookings',[BookingController::class,'store']);
    Route::get('/bookings/me',[BookingController::class,'myBookings']);
    Route::get('/bookings/technician',[BookingController::class,'technicianBookings']);
    Route::post('/bookings/{id}/accept',[BookingController::class,'accept']);
    Route::post('/bookings/{id}/reject',[BookingController::class,'reject']);
    Route::post('/bookings/{id}/cancel',[BookingController::class,'cancel']);
    Route::post('/bookings/{id}/complete',[BookingController::class,'complete']);
    Route::get('/bookings/{id}',[BookingController::class,'show']);

    // invoices
    Route::post('/invoices',[InvoiceController::class,'store']);
    Route::get('/invoices/my',[InvoiceController::class,'myInvoices']);
    Route::get('/invoices/{booking_id}',[InvoiceController::class,'show']);
    Route::put('/invoices/{id}/pay',[InvoiceController::class,'markPaid']);
});
