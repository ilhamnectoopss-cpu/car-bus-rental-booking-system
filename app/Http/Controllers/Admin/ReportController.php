<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $fromDate = $request->input('from_date');
        $toDate = $request->input('to_date');

        $bookingsQuery = Booking::with(['vehicle', 'payments'])->latest();
        $paymentsQuery = Payment::with(['booking', 'verifier'])->latest();

        if ($fromDate) {
            $bookingsQuery->whereDate('created_at', '>=', $fromDate);
            $paymentsQuery->whereDate('created_at', '>=', $fromDate);
        }

        if ($toDate) {
            $bookingsQuery->whereDate('created_at', '<=', $toDate);
            $paymentsQuery->whereDate('created_at', '<=', $toDate);
        }

        $totalBookings = (clone $bookingsQuery)->count();
        $confirmedBookings = (clone $bookingsQuery)
            ->where('booking_status', 'confirmed')
            ->count();
        $pendingBookings = (clone $bookingsQuery)
            ->where('booking_status', 'pending')
            ->count();

        $totalRevenue = (clone $paymentsQuery)
            ->where('status', 'verified')
            ->sum('amount');

        $pendingRevenue = (clone $paymentsQuery)
            ->where('status', 'pending')
            ->sum('amount');

        $bookings = $bookingsQuery
            ->paginate(10, ['*'], 'bookings_page')
            ->withQueryString();

        $payments = $paymentsQuery
            ->paginate(10, ['*'], 'payments_page')
            ->withQueryString();

        return view('admin.reports.index', compact(
            'fromDate',
            'toDate',
            'totalBookings',
            'confirmedBookings',
            'pendingBookings',
            'totalRevenue',
            'pendingRevenue',
            'bookings',
            'payments'
        ));
    }
}
