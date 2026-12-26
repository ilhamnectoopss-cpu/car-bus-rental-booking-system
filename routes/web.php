<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\BookingController;
use App\Http\Controllers\PaymentController;

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\OperationsController;


// ==========================================
// ROUTE CUSTOMER
// ==========================================

Route::post('/bookings', [BookingController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('bookings.store');

// Cek booking menggunakan kode dan WhatsApp.
Route::post('/bookings/{bookingCode}/lookup', [
    PaymentController::class,
    'show'
])
    ->middleware('throttle:5,1')
    ->name('bookings.lookup');

// Mengirim pembayaran dan bukti transfer.
Route::post('/bookings/{bookingCode}/payments', [
    PaymentController::class,
    'store'
])
    ->middleware('throttle:5,1')
    ->name('bookings.payments.store');


// ==========================================
// ROUTE ADMIN
// ==========================================

Route::prefix('admin')->name('admin.')->group(function () {

    // LOGIN
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:5,1')
        ->name('login.submit');


    // HALAMAN ADMIN
    Route::middleware(['auth', 'admin'])->group(function () {

        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

        Route::get('/operations', [OperationsController::class, 'index'])
            ->name('operations.index');

        // Melihat bukti pembayaran secara privat.
        Route::get('/payments/{payment}/proof', [
            OperationsController::class,
            'showPaymentProof'
        ])->name('payments.show-proof');

        // Verifikasi atau penolakan pembayaran.
        Route::patch('/payments/{payment}/status', [
            OperationsController::class,      
            'updatePaymentStatus'
        ])
            ->middleware('throttle:10,1')
            ->name('payments.update-status');

        // Status perjalanan.
        Route::patch('/bookings/{booking}/trip-status', [
            OperationsController::class,
            'updateTripStatus'
        ])->name('bookings.update-trip-status');

        // Logout.
        Route::post('/logout', [AuthController::class, 'logout'])
            ->name('logout');
    });
});
