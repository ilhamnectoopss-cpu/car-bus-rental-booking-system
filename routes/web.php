<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\OperationsController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\RouteController;
use App\Http\Controllers\Admin\ScheduleController;
use App\Http\Controllers\Admin\VehicleController;
use App\Http\Controllers\Admin\WhatsappTemplateController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\PaymentController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Halaman & alur Customer (tanpa login)
Route::get('/', [BookingController::class, 'create'])->name('customer.home');
Route::get('/booking', [BookingController::class, 'create'])->name('customer.booking');

Route::post('/bookings', [BookingController::class, 'store'])
    ->middleware('throttle:20,1')
    ->name('bookings.store');

Route::get('/bookings/check', function (Request $request) {
    return view('customer.check', [
        'prefillCode' => $request->query('booking_code', ''),
    ]);
})->name('bookings.check.form');

Route::post('/bookings/{bookingCode}/check', [PaymentController::class, 'show'])
    ->middleware('throttle:30,1')
    ->name('bookings.check');

Route::post('/bookings/{bookingCode}/payments', [PaymentController::class, 'store'])
    ->middleware('throttle:20,1')
    ->name('bookings.payments.store');

// Autentikasi Admin
Route::get('admin/login', [AuthController::class, 'showLogin'])->name('admin.login');
Route::post('admin/login', [AuthController::class, 'login'])->name('admin.login.submit');
Route::post('admin/logout', [AuthController::class, 'logout'])->name('admin.logout');

// Panel Administrator
Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

        Route::get('operations', [OperationsController::class, 'index'])
            ->name('operations.index');

        Route::get('payments/{payment}/proof', [OperationsController::class, 'showPaymentProof'])
            ->name('payments.show-proof');

        Route::patch('payments/{payment}/status', [OperationsController::class, 'updatePaymentStatus'])
            ->name('payments.update-status');

        Route::patch('bookings/{booking}/status', [OperationsController::class, 'updateBookingStatus'])
            ->name('bookings.update-status');

        Route::patch('bookings/{booking}/trip-status', [OperationsController::class, 'updateTripStatus'])
            ->name('bookings.update-trip-status');

        Route::resource('vehicles', VehicleController::class)
            ->except(['show']);

        Route::resource('schedules', ScheduleController::class)
            ->except(['show']);

        Route::post('schedules/{schedule}/seats', [ScheduleController::class, 'storeSeat'])
            ->name('schedules.seats.store');

        Route::delete('schedules/{schedule}/seats/{seat}', [ScheduleController::class, 'destroySeat'])
            ->name('schedules.seats.destroy');

        Route::resource('routes', RouteController::class)
            ->except(['show']);

        Route::get('reports', [ReportController::class, 'index'])
            ->name('reports.index');

        Route::resource('whatsapp-templates', WhatsappTemplateController::class)
            ->except(['show']);
    });