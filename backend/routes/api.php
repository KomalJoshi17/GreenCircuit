<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\BookingController;

// Auth
Route::post('auth/register', [AuthController::class, 'register']);
Route::post('auth/login', [AuthController::class, 'login']);
Route::middleware('auth:api')->get('auth/me', [AuthController::class, 'me']);

// Bookings
Route::middleware('auth:api')->group(function () {
    Route::post('bookings', [BookingController::class, 'create']);
    Route::get('bookings', [BookingController::class, 'index']);
    Route::get('bookings/{id}', [BookingController::class, 'show']);
    Route::patch('bookings/{id}/status', [BookingController::class, 'updateStatus']);
});
