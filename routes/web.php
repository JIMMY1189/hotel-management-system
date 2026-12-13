<?php

use App\Http\Controllers\BookingController;
use App\Http\Controllers\GuestController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\RoomManagementController;
use App\Http\Controllers\StaffController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('rooms.index');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        return redirect()->route('rooms.index');
    })->name('dashboard');

    // All authenticated staff can view Rooms Overview
    Route::get('/rooms', [RoomController::class, 'index'])->name('rooms.index');

    // Housekeeping & Admin can mark cleaning rooms as available
    Route::middleware('role:admin,housekeeping')->group(function () {
        Route::patch('/rooms/{room}/available', [RoomController::class, 'markAvailable'])->name('rooms.available');
    });

    // Admin & Receptionist can manage Guests, Bookings, Check-in/out & Billing
    Route::middleware('role:admin,receptionist')->group(function () {
        Route::get('/guests', [GuestController::class, 'index'])->name('guests.index');
        Route::post('/guests', [GuestController::class, 'store'])->name('guests.store');

        Route::get('/bookings', [BookingController::class, 'index'])->name('bookings.index');
        Route::post('/bookings', [BookingController::class, 'store'])->name('bookings.store');
        Route::post('/bookings/{booking}/check-in', [BookingController::class, 'checkIn'])->name('bookings.checkin');
        Route::post('/bookings/{booking}/check-out', [BookingController::class, 'checkOut'])->name('bookings.checkout');
        Route::post('/bookings/{booking}/cancel', [BookingController::class, 'cancel'])->name('bookings.cancel');
        Route::patch('/invoices/{invoice}/pay', [BookingController::class, 'payInvoice'])->name('invoices.pay');
    });

    // Admin only: Staff & Room Types / Rooms Management
    Route::middleware('role:admin')->group(function () {
        Route::get('/staff', [StaffController::class, 'index'])->name('staff.index');
        Route::post('/staff', [StaffController::class, 'store'])->name('staff.store');
        Route::patch('/staff/{user}/role', [StaffController::class, 'updateRole'])->name('staff.role');

        Route::get('/admin/rooms', [RoomManagementController::class, 'index'])->name('admin.rooms.index');
        Route::post('/admin/room-types', [RoomManagementController::class, 'storeRoomType'])->name('admin.room-types.store');
        Route::patch('/admin/room-types/{roomType}', [RoomManagementController::class, 'updateRoomTypePrice'])->name('admin.room-types.update');
        Route::post('/admin/rooms', [RoomManagementController::class, 'storeRoom'])->name('admin.rooms.store');
        Route::patch('/admin/rooms/{room}', [RoomManagementController::class, 'updateRoom'])->name('admin.rooms.update');
        Route::delete('/admin/rooms/{room}', [RoomManagementController::class, 'destroyRoom'])->name('admin.rooms.destroy');
        Route::delete('/admin/room-types/{roomType}', [RoomManagementController::class, 'destroyRoomType'])->name('admin.room-types.destroy');
    });

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';