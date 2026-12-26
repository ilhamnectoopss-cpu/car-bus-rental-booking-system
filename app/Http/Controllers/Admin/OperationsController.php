<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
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
    /**
     * Menampilkan daftar pembayaran dan pemesanan.
     */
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

    /**
     * Melihat bukti pembayaran dari penyimpanan private.
     * Rute wajib dilindungi middleware auth dan admin.
     */
    public function showPaymentProof(Payment $payment): BinaryFileResponse
    {
        abort_unless($payment->proof_path, 404);

        $disk = Storage::disk('local');

        abort_unless($disk->exists($payment->proof_path), 404);

        $path = $disk->path($payment->proof_path);

        $mimeType = mime_content_type($path);

        abort_unless(
            in_array($mimeType, [
                'image/jpeg',
                'image/png',
                'application/pdf',
            ], true),
            404
        );

        return response()->file($path, [
            'Content-Type' => $mimeType,
            'X-Content-Type-Options' => 'nosniff',
            'Content-Security-Policy' => "default-src 'none'; sandbox",
            'Cache-Control' => 'private, no-store, max-age=0',
        ]);
    }

    /**
     * Memverifikasi atau menolak pembayaran.
     */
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
            // Ambil booking ID untuk menentukan urutan lock.
            $bookingId = Payment::whereKey($payment->id)
                ->value('booking_id');

            if (!$bookingId) {
                abort(404);
            }

            // Urutan lock konsisten: Booking kemudian Payment.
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

    /**
     * Memperbarui status perjalanan.
     */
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
                        'Status perjalanan hanya dapat diubah untuk booking yang sudah confirmed.',
                ]);
            }

            $lockedBooking->update([
                'trip_status' => $validated['trip_status'],
            ]);
        });

        return back()->with(
            'success',
            'Status perjalanan berhasil diperbarui.'
        );
    }
}
