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
        // Statistik kendaraan
        $totalVehicles = Vehicle::count();

        // Statistik pemesanan
        $totalBookings = Booking::count();

        $pendingBookings = Booking::where(
            'booking_status',
            'pending'
        )->count();

        $confirmedBookings = Booking::where(
            'booking_status',
            'confirmed'
        )->count();

        // Statistik pembayaran
        $pendingPayments = Payment::where(
            'status',
            'pending'
        )->count();

        // Total pembayaran yang sudah diverifikasi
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
