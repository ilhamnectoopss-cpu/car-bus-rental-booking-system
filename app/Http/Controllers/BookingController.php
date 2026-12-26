<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\BookingSeat;
use App\Models\Schedule;
use App\Models\Seat;
use App\Models\Vehicle;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class BookingController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'service_type' => ['required', 'in:car,bus'],
            'vehicle_id' => ['required', 'exists:vehicles,id'],
            'schedule_id' => [
                'nullable',
                'required_if:service_type,bus',
                'exists:schedules,id'
            ],
            'route_id' => ['nullable', 'exists:routes,id'],
            'customer_name' => ['required', 'string', 'max:150'],
            'id_card_number' => ['required', 'string', 'max:50'],
            'whatsapp_number' => ['required', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:150'],
            'pickup_location' => ['nullable', 'string', 'max:255'],
            'dropoff_location' => ['nullable', 'string', 'max:255'],
            'rental_start_date' => ['required', 'date', 'after_or_equal:today'],
            'rental_end_date' => [
                'nullable',
                'date',
                'after_or_equal:rental_start_date'
            ],
            'total_passengers' => ['nullable', 'integer', 'min:1'],
            'seat_ids' => ['nullable', 'array', 'min:1'],
            'seat_ids.*' => ['required', 'integer', 'distinct', 'exists:seats,id'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        return DB::transaction(function () use ($validated) {

            // Kunci kendaraan untuk mencegah pemesanan bersamaan.
            $vehicle = Vehicle::whereKey($validated['vehicle_id'])
                ->lockForUpdate()
                ->firstOrFail();

            if ($vehicle->type !== $validated['service_type']) {
                throw ValidationException::withMessages([
                    'vehicle_id' => 'Jenis kendaraan tidak sesuai dengan layanan yang dipilih.',
                ]);
            }

            if ($vehicle->status !== 'available') {
                throw ValidationException::withMessages([
                    'vehicle_id' => 'Kendaraan sedang tidak tersedia.',
                ]);
            }

            $totalAmount = 0;
            $schedule = null;
            $routeId = $validated['route_id'] ?? null;
            $seatIds = $validated['seat_ids'] ?? [];
            $passengers = $validated['total_passengers'] ?? 1;

            if ($validated['service_type'] === 'bus') {

                $schedule = Schedule::with('route')
                    ->whereKey($validated['schedule_id'])
                    ->lockForUpdate()
                    ->firstOrFail();

                if ((int) $schedule->vehicle_id !== (int) $vehicle->id) {
                    throw ValidationException::withMessages([
                        'schedule_id' => 'Jadwal tidak sesuai dengan bus yang dipilih.',
                    ]);
                }

                if ($schedule->status !== 'scheduled') {
                    throw ValidationException::withMessages([
                        'schedule_id' => 'Jadwal keberangkatan sudah tidak tersedia.',
                    ]);
                }

                if (empty($seatIds)) {
                    throw ValidationException::withMessages([
                        'seat_ids' => 'Silakan pilih minimal satu nomor kursi bus.',
                    ]);
                }

                if (count($seatIds) > $vehicle->capacity) {
                    throw ValidationException::withMessages([
                        'seat_ids' => 'Jumlah kursi melebihi kapasitas kendaraan.',
                    ]);
                }

                $validSeatsCount = Seat::where('vehicle_id', $vehicle->id)
                    ->where('is_active', true)
                    ->whereIn('id', $seatIds)
                    ->count();

                if ($validSeatsCount !== count($seatIds)) {
                    throw ValidationException::withMessages([
                        'seat_ids' => 'Terdapat nomor kursi yang tidak valid atau tidak aktif.',
                    ]);
                }

                // Kunci data kursi yang dipilih.
                $lockedSeats = Seat::where('vehicle_id', $vehicle->id)
                    ->whereIn('id', $seatIds)
                    ->orderBy('id')
                    ->lockForUpdate()
                    ->get();

                if ($lockedSeats->count() !== count($seatIds)) {
                    throw ValidationException::withMessages([
                        'seat_ids' => 'Data kursi tidak valid.',
                    ]);
                }

                $alreadyBooked = BookingSeat::where('schedule_id', $schedule->id)
                    ->whereIn('seat_id', $seatIds)
                    ->whereHas('booking', function ($query) {
                        $query->whereIn('booking_status', [
                            'pending',
                            'confirmed'
                        ]);
                    })
                    ->exists();

                if ($alreadyBooked) {
                    throw ValidationException::withMessages([
                        'seat_ids' => 'Salah satu atau beberapa kursi sudah dipesan pada jadwal ini.',
                    ]);
                }

                $routeId = $routeId ?? $schedule->route_id;
                $passengers = count($seatIds);
                $totalAmount = (float) $schedule->price * $passengers;

            } else {

                $startDate = Carbon::parse(
                    $validated['rental_start_date']
                )->startOfDay();

                $endDate = Carbon::parse(
                    $validated['rental_end_date']
                    ?? $validated['rental_start_date']
                )->startOfDay();

                $days = $startDate->diffInDays($endDate) + 1;

                $overlappingBooking = Booking::where(
                    'vehicle_id',
                    $vehicle->id
                )
                    ->where('service_type', 'car')
                    ->whereIn('booking_status', [
                        'pending',
                        'confirmed'
                    ])
                    ->whereDate(
                        'rental_start_date',
                        '<=',
                        $endDate->toDateString()
                    )
                    ->whereDate(
                        DB::raw('COALESCE(rental_end_date, rental_start_date)'),
                        '>=',
                        $startDate->toDateString()
                    )
                    ->exists();

                if ($overlappingBooking) {
                    throw ValidationException::withMessages([
                        'rental_start_date' => 'Mobil sudah dipesan pada tanggal penyewaan tersebut.',
                    ]);
                }

                $totalAmount = (float) $vehicle->price_per_day * $days;
            }

            // Membuat kode booking unik.
            do {
                $bookingCode = 'BK-' .
                    now()->format('Ymd') .
                    '-' .
                    strtoupper(Str::random(4));
            } while (
                Booking::where('booking_code', $bookingCode)->exists()
            );

            $booking = Booking::create([
                'booking_code' => $bookingCode,
                'booking_type' => $validated['service_type'] === 'bus'
                    ? 'seat_ticket'
                    : 'daily_rental',
                'service_type' => $validated['service_type'],
                'vehicle_id' => $vehicle->id,
                'schedule_id' => $schedule?->id,
                'route_id' => $routeId,
                'customer_name' => $validated['customer_name'],
                'id_card_number' => $validated['id_card_number'],
                'whatsapp_number' => $validated['whatsapp_number'],
                'email' => $validated['email'] ?? null,
                'pickup_location' => $validated['pickup_location'] ?? null,
                'dropoff_location' => $validated['dropoff_location'] ?? null,
                'rental_start_date' => $validated['rental_start_date'],
                'rental_end_date' => $validated['rental_end_date']
                    ?? $validated['rental_start_date'],
                'total_passengers' => $passengers,
                'total_amount' => $totalAmount,
                'booking_status' => 'pending',
                'trip_status' => 'not_started',
                'notes' => $validated['notes'] ?? null,
            ]);

            // Simpan kursi bus.
            if ($validated['service_type'] === 'bus') {
                foreach ($seatIds as $seatId) {
                    BookingSeat::create([
                        'booking_id' => $booking->id,
                        'seat_id' => $seatId,
                        'schedule_id' => $schedule->id,
                    ]);
                }
            }

            // Respons hanya berisi informasi yang diperlukan.
            return response()->json([
                'message' => 'Pemesanan berhasil dibuat.',
                'data' => [
                    'booking_code' => $booking->booking_code,
                    'service_type' => $booking->service_type,
                    'customer_name' => $booking->customer_name,
                    'vehicle' => [
                        'name' => $vehicle->name,
                        'type' => $vehicle->type,
                    ],
                    'rental_start_date' => $booking->rental_start_date,
                    'rental_end_date' => $booking->rental_end_date,
                    'total_passengers' => $booking->total_passengers,
                    'total_amount' => $booking->total_amount,
                    'booking_status' => $booking->booking_status,
                    'trip_status' => $booking->trip_status,
                ],
            ], 201);
        });
    }
}
