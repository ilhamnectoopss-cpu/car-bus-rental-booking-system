<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\BookingSeat;
use App\Models\Payment;
use App\Models\WhatsappTemplate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class OperationsController extends Controller
{
    public function index()
    {
        $payments = Payment::with('booking')
            ->latest()
            ->paginate(10, ['*'], 'payments_page');

        $bookings = Booking::with('vehicle')
            ->latest()
            ->paginate(10, ['*'], 'bookings_page');

        return view('admin.operations.index', compact(
            'payments',
            'bookings'
        ));
    }

    public function showPaymentProof(Payment $payment): BinaryFileResponse
    {
        abort_unless($payment->proof_path, 404);

        $cleanPath = ltrim(
            (string) preg_replace('#^(storage/|public/)#', '', $payment->proof_path),
            '/'
        );

        $resolvedPath = null;

        foreach (['local', 'public'] as $diskName) {
            $disk = Storage::disk($diskName);
            if ($disk->exists($cleanPath)) {
                $resolvedPath = $disk->path($cleanPath);
                break;
            }
        }

        abort_unless($resolvedPath && is_file($resolvedPath), 404);

        $mimeType = mime_content_type($resolvedPath);

        abort_unless(
            in_array($mimeType, [
                'image/jpeg',
                'image/png',
                'application/pdf',
            ], true),
            404
        );

        return response()->file($resolvedPath, [
            'Content-Type' => $mimeType,
            'X-Content-Type-Options' => 'nosniff',
            'Content-Security-Policy' => "default-src 'none'; sandbox",
            'Cache-Control' => 'private, no-store, max-age=0',
        ]);
    }

    public function updatePaymentStatus(
        Request $request,
        Payment $payment
    ) {
        $validated = $request->validate([
            'status' => [
                'required',
                Rule::in(['verified', 'rejected']),
            ],
        ]);

        $whatsappMessage = DB::transaction(function () use (
            $payment,
            $validated
        ) {
            $bookingId = Payment::whereKey($payment->id)
                ->value('booking_id');

            if (!$bookingId) {
                abort(404);
            }

            $booking = Booking::whereKey($bookingId)
                ->lockForUpdate()
                ->firstOrFail();

            $lockedPayment = Payment::whereKey($payment->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ((int) $lockedPayment->booking_id !== (int) $booking->id) {
                throw ValidationException::withMessages([
                    'status' => 'Data pembayaran tidak sesuai dengan booking.',
                ]);
            }

            if ($lockedPayment->status !== 'pending') {
                throw ValidationException::withMessages([
                    'status' => 'Pembayaran ini sudah diproses.',
                ]);
            }

            if ($booking->booking_status !== 'pending') {
                throw ValidationException::withMessages([
                    'status' => 'Booking tidak lagi berstatus pending.',
                ]);
            }

            $newStatus = $validated['status'];

            $lockedPayment->update([
                'status' => $newStatus,
                'verified_by' => auth()->id(),
                'verified_at' => $newStatus === 'verified' ? now() : null,
            ]);

            if ($newStatus !== 'verified') {
                return null;
            }

            $booking->update([
                'booking_status' => 'confirmed',
            ]);

            $template = WhatsappTemplate::where(
                'event_key',
                'booking_confirmed'
            )
                ->where('is_active', true)
                ->first();

            if (!$template) {
                return null;
            }

            return str_replace(
                [
                    '{customer_name}',
                    '{booking_code}',
                    '{total_amount}',
                ],
                [
                    $booking->customer_name,
                    $booking->booking_code,
                    number_format(
                        (float) $booking->total_amount,
                        0,
                        ',',
                        '.'
                    ),
                ],
                $template->message_body
            );
        });

        return back()
            ->with(
                'success',
                $validated['status'] === 'verified'
                    ? 'Pembayaran berhasil diverifikasi.'
                    : 'Pembayaran berhasil ditolak.'
            )
            ->with('whatsapp_message', $whatsappMessage);
    }

    public function updateBookingStatus(
        Request $request,
        Booking $booking
    ) {
        $validated = $request->validate([
            'booking_status' => [
                'required',
                Rule::in(['pending', 'confirmed', 'cancelled', 'expired']),
            ],
        ]);

        DB::transaction(function () use ($booking, $validated) {
            $lockedBooking = Booking::whereKey($booking->id)
                ->lockForUpdate()
                ->firstOrFail();

            $newStatus = $validated['booking_status'];
            $updateData = ['booking_status' => $newStatus];

            if (in_array($newStatus, ['cancelled', 'expired'], true)) {
                $updateData['trip_status'] = 'cancelled';
                BookingSeat::where('booking_id', $lockedBooking->id)->delete();
            }

            $lockedBooking->update($updateData);
        });

        return back()->with('success', 'Status pemesanan berhasil diperbarui.');
    }

    public function updateTripStatus(
        Request $request,
        Booking $booking
    ) {
        $validated = $request->validate([
            'trip_status' => [
                'required',
                Rule::in([
                    'not_started',
                    'ongoing',
                    'completed',
                    'cancelled',
                ]),
            ],
        ]);

        DB::transaction(function () use ($booking, $validated) {
            $lockedBooking = Booking::whereKey($booking->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedBooking->booking_status !== 'confirmed') {
                throw ValidationException::withMessages([
                    'trip_status' =>
                        'Status perjalanan hanya dapat diubah untuk booking yang sudah dikonfirmasi.',
                ]);
            }

            $lockedBooking->update([
                'trip_status' => $validated['trip_status'],
            ]);

            if ($validated['trip_status'] === 'cancelled') {
                BookingSeat::where('booking_id', $lockedBooking->id)->delete();
            }
        });

        return back()->with(
            'success',
            'Status perjalanan berhasil diperbarui.'
        );
    }
}