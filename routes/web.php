<?php

use App\Http\Controllers\AdminRideController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('admin.rides.index');
});

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/rides', [AdminRideController::class, 'index'])->name('rides.index');
    Route::get('/rides/{id}', [AdminRideController::class, 'show'])->name('rides.show');
});