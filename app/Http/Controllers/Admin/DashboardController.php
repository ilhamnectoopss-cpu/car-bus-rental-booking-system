<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Payment;
use App\Models\Vehicle;

class DashboardController extends Controller
{
    public function index()
    {
        $totalVehicles = Vehicle::count();

        $totalBookings = Booking::count();

        $pendingBookings = Booking::where(
            'booking_status',
            'pending'
        )->count();

        $confirmedBookings = Booking::where(
            'booking_status',
            'confirmed'
        )->count();

        $pendingPayments = Payment::where(
            'status',
            'pending'
        )->count();

        $totalRevenue = Payment::where(
            'status',
            'verified'
        )->sum('amount');

        return view('admin.dashboard', compact(
            'totalVehicles',
            'totalBookings',
            'pendingBookings',
            'confirmedBookings',
            'pendingPayments',
            'totalRevenue'
        ));
    }
}

