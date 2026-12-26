<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Throwable;

class PaymentController extends Controller
{
    /**
     * Menyamakan format nomor WhatsApp.
     * Contoh: 0812..., 62812..., +62812...
     */
    private function normalizeWhatsapp(string $number): string
    {
        $number = preg_replace('/\D+/', '', $number);

        if (str_starts_with($number, '0')) {
            $number = '62' . substr($number, 1);
        } elseif (str_starts_with($number, '8')) {
            $number = '62' . $number;
        }

        return $number;
    }

    /**
     * Cek detail booking dengan kode booking dan nomor WhatsApp.
     * Endpoint menggunakan POST.
     */
    public function show(Request $request, string $bookingCode)
    {
        $validated = $request->validate([
            'whatsapp_number' => [
                'required',
                'string',
                'max:30',
            ],
        ]);

        $booking = Booking::with([
            'vehicle',
            'route',
            'schedule',
            'payments',
        ])
            ->where('booking_code', $bookingCode)
            ->first();

        if (!$booking) {
            throw ValidationException::withMessages([
                'booking_code' => 'Kode booking atau nomor WhatsApp tidak sesuai.',
            ]);
        }

        $submittedNumber = $this->normalizeWhatsapp(
            $validated['whatsapp_number']
        );

        $storedNumber = $this->normalizeWhatsapp(
            $booking->whatsapp_number
        );

        if (
            $submittedNumber === '' ||
            $storedNumber === '' ||
            !hash_equals($storedNumber, $submittedNumber)
        ) {
            throw ValidationException::withMessages([
                'booking_code' => 'Kode booking atau nomor WhatsApp tidak sesuai.',
            ]);
        }

        return response()->json([
            'message' => 'Detail pemesanan ditemukan.',
            'data' => [
                'booking_code' => $booking->booking_code,
                'booking_type' => $booking->booking_type,
                'service_type' => $booking->service_type,
                'customer_name' => $booking->customer_name,

                'vehicle' => $booking->vehicle ? [
                    'name' => $booking->vehicle->name,
                    'type' => $booking->vehicle->type,
                    'capacity' => $booking->vehicle->capacity,
                ] : null,

                'route' => $booking->route ? [
                    'origin' => $booking->route->origin,
                    'destination' => $booking->route->destination,
                    'pickup_location' => $booking->route->pickup_location,
                    'dropoff_location' => $booking->route->dropoff_location,
                ] : null,

                'schedule' => $booking->schedule ? [
                    'departure_at' => $booking->schedule->departure_at,
                    'arrival_at' => $booking->schedule->arrival_at,
                    'price' => $booking->schedule->price,
                ] : null,

                'pickup_location' => $booking->pickup_location,
                'dropoff_location' => $booking->dropoff_location,
                'rental_start_date' => $booking->rental_start_date,
                'rental_end_date' => $booking->rental_end_date,
                'total_passengers' => $booking->total_passengers,
                'total_amount' => $booking->total_amount,
                'booking_status' => $booking->booking_status,
                'trip_status' => $booking->trip_status,

                // Tidak mengirim proof_path atau data pribadi lainnya.
                'payments' => $booking->payments->map(function ($payment) {
                    return [
                        'payment_method' => $payment->payment_method,
                        'amount' => $payment->amount,
                        'status' => $payment->status,
                        'paid_at' => $payment->paid_at,
                        'verified_at' => $payment->verified_at,
                    ];
                })->values(),
            ],
        ]);
    }

    /**
     * Mencatat pembayaran pelanggan.
     */
    public function store(Request $request, string $bookingCode)
    {
        $validated = $request->validate([
            'payment_method' => [
                'required',
                'string',
                'in:transfer_bank',
            ],

            'amount' => [
                'required',
                'numeric',
                'min:1',
            ],

            'proof' => [
                'required',
                'file',
                'mimes:jpg,jpeg,png,pdf',
                'max:5120',
            ],
        ]);

        // File disimpan di disk private, bukan public.
        $proofPath = $request->file('proof')->store(
            'payment-proofs',
            'local'
        );

        try {
            return DB::transaction(function () use (
                $validated,
                $bookingCode,
                $proofPath
            ) {
                // Kunci booking terlebih dahulu.
                $booking = Booking::where('booking_code', $bookingCode)
                    ->lockForUpdate()
                    ->firstOrFail();

                if (in_array(
                    $booking->booking_status,
                    ['cancelled', 'expired'],
                    true
                )) {
                    throw ValidationException::withMessages([
                        'booking_code' => 'Pemesanan sudah dibatalkan atau kedaluwarsa.',
                    ]);
                }

                if ($booking->booking_status === 'confirmed') {
                    throw ValidationException::withMessages([
                        'booking_code' => 'Pemesanan sudah dikonfirmasi.',
                    ]);
                }

                // Kunci seluruh pembayaran booking tersebut.
                $existingPayments = Payment::where(
                    'booking_id',
                    $booking->id
                )
                    ->lockForUpdate()
                    ->get();

                $hasActivePayment = $existingPayments->contains(
                    fn ($payment) => in_array(
                        $payment->status,
                        ['pending', 'verified'],
                        true
                    )
                );

                if ($hasActivePayment) {
                    throw ValidationException::withMessages([
                        'payment' => 'Pembayaran masih menunggu verifikasi atau sudah berhasil diverifikasi.',
                    ]);
                }

                $submittedAmount = number_format(
                    (float) $validated['amount'],
                    2,
                    '.',
                    ''
                );

                $bookingAmount = number_format(
                    (float) $booking->total_amount,
                    2,
                    '.',
                    ''
                );

                if ($submittedAmount !== $bookingAmount) {
                    throw ValidationException::withMessages([
                        'amount' => 'Nominal pembayaran tidak sesuai dengan total pemesanan.',
                    ]);
                }

                $payment = Payment::create([
                    'booking_id' => $booking->id,
                    'verified_by' => null,
                    'payment_method' => 'transfer_bank',
                    'amount' => $booking->total_amount,
                    'proof_path' => $proofPath,
                    'status' => 'pending',
                    'reference_code' => null,
                    'paid_at' => now(),
                    'verified_at' => null,
                ]);

                return response()->json([
                    'message' => 'Pembayaran berhasil dicatat dan menunggu verifikasi admin.',
                    'data' => [
                        'booking_code' => $booking->booking_code,
                        'payment_method' => $payment->payment_method,
                        'amount' => $payment->amount,
                        'status' => $payment->status,
                    ],
                ], 201);
            });
        } catch (Throwable $exception) {
            // Hapus file jika transaksi database gagal.
            if (Storage::disk('local')->exists($proofPath)) {
                Storage::disk('local')->delete($proofPath);
            }

            throw $exception;
        }
    }
}
