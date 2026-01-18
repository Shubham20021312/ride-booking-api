<?php

use App\Http\Controllers\Api\DriverRideController;
use App\Http\Controllers\Api\PassengerRideController;
use Illuminate\Support\Facades\Route;

// Passenger routes
Route::prefix('passenger')->middleware('check.user.type:passenger')->group(function () {
    Route::post('/rides', [PassengerRideController::class, 'createRide']);
    Route::post('/rides/{ride}/approve-driver', [PassengerRideController::class, 'approveDriver']);
    Route::post('/rides/{ride}/complete', [PassengerRideController::class, 'completeRide']);
});

// Driver routes
Route::prefix('driver')->middleware('check.user.type:driver')->group(function () {
    Route::post('/location', [DriverRideController::class, 'updateLocation']);
    Route::get('/rides/nearby', [DriverRideController::class, 'getNearbyRides']);
    Route::post('/rides/{ride}/request', [DriverRideController::class, 'requestRide']);
    Route::post('/rides/{ride}/complete', [DriverRideController::class, 'completeRide']);
});