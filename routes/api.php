<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{
   AuthController,
   EventController,
   BookingController,
   TicketController,
   PaymentController
};

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);

    /*
    |--------------------------------------------------------------------------
    | EVENT MODULE
    |--------------------------------------------------------------------------
    */
    Route::get('/events', [EventController::class, 'index']);
    Route::get('/events/{id}', [EventController::class, 'show']);
    Route::post('/events', [EventController::class, 'store'])->middleware('role:admin,organizer');
    Route::put('/events/{id}', [EventController::class, 'update'])->middleware('role:admin,organizer');
    Route::delete('/events/{id}', [EventController::class, 'destroy'])->middleware('role:admin,organizer');

    /*
    |--------------------------------------------------------------------------
    | TICKET MODULE
    |--------------------------------------------------------------------------
    */
    Route::post('/events/{event}/tickets', [TicketController::class, 'store'])->middleware('role:admin,organizer');
    Route::put('/tickets/{ticket}', [TicketController::class, 'update'])->middleware('role:admin,organizer');
    Route::delete('/tickets/{ticket}', [TicketController::class, 'destroy'])->middleware('role:admin,organizer');

    /*
    |--------------------------------------------------------------------------
    | BOOKING MODULE
    |--------------------------------------------------------------------------
    */
    Route::post('/tickets/{id}/bookings', [BookingController::class, 'store'])
        ->middleware(['role:customer', 'prevent.double.booking']);

    Route::get('/bookings', [BookingController::class, 'index'])->middleware('role:customer');
    Route::put('/bookings/{id}/cancel', [BookingController::class, 'cancel'])->middleware('role:customer');

    /*
    |--------------------------------------------------------------------------
    | PAYMENT MODULE
    |--------------------------------------------------------------------------
    */
    Route::post('/bookings/{id}/payment', [PaymentController::class, 'pay']);
    Route::get('/payments/{id}', [PaymentController::class, 'show']);
});