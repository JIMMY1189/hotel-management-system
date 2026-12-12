<?php

use App\Http\Controllers\BookingController;
use App\Http\Controllers\GuestController;
use App\Http\Controllers\RoomController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('rooms.index');
});

Route::get('/rooms', [RoomController::class, 'index'])->name('rooms.index');
Route::patch('/rooms/{room}/available', [RoomController::class, 'markAvailable'])->name('rooms.available');

Route::get('/guests', [GuestController::class, 'index'])->name('guests.index');
Route::post('/guests', [GuestController::class, 'store'])->name('guests.store');

Route::get('/bookings', [BookingController::class, 'index'])->name('bookings.index');
Route::post('/bookings', [BookingController::class, 'store'])->name('bookings.store');
Route::post('/bookings/{booking}/check-in', [BookingController::class, 'checkIn'])->name('bookings.checkin');
Route::post('/bookings/{booking}/check-out', [BookingController::class, 'checkOut'])->name('bookings.checkout');
Route::patch('/invoices/{invoice}/pay', [BookingController::class, 'payInvoice'])->name('invoices.pay');