<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\TripController;
use Illuminate\Support\Facades\Route;

Route::get('/', [TripController::class, 'index'])->name('trips.index');
Route::get('/paket/{package}', [TripController::class, 'show'])->name('trips.show');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::post('/paket/{package}/pesan', [TripController::class, 'storeBooking'])->name('bookings.store');
    Route::get('/pesanan-saya', [TripController::class, 'myBookings'])->name('bookings.index');
    Route::get('/pesanan/{booking}', [TripController::class, 'showBooking'])->name('bookings.show');
    Route::post('/pesanan/{booking}/bayar', [TripController::class, 'uploadPayment'])->name('bookings.pay');
    Route::post('/pesanan/{booking}/ulasan', [TripController::class, 'storeReview'])->name('bookings.review');

    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::post('/booking/{booking}/status', [AdminController::class, 'updateStatus'])->name('booking.status');
        Route::post('/paket', [AdminController::class, 'storePackage'])->name('package.store');
    });
});