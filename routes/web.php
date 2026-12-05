<?php

use App\Http\Controllers\BookingRequestController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');
Route::post('/booking-requests', [BookingRequestController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('booking.store');
