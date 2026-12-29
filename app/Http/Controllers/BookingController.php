<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\BookingSeat;
use App\Models\Schedule;
use App\Models\Seat;
use App\Models\Vehicle;
use App\Models\WhatsappTemplate;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class BookingController extends Controller
{
    private function generateCaptchaChallenge(Request $request): string
    {
        $a = random_int(2, 9);
        $b = random_int(1, 9);
        $request->session()->put('booking_captcha_answer', (string) ($a + $b));

        return "Berapa hasil dari {$a} + {$b}?";
    }

    private function buildWhatsappMessage(string $eventKey, Booking $booking): ?string
    {
        $template = WhatsappTemplate::where('event_key', $eventKey)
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
                number_format((float) $booking->total_amount, 0, ',', '.'),
            ],
            $template->message_body
        );
    }

    public function create(Request $request)
    {
        $cars = Vehicle::where('type', 'car')
            ->where('status', 'available')
            ->orderBy('name')
            ->get();

        $buses = Vehicle::with(['seats' => function ($query) {
            $query->where('is_active', true)->orderBy('id');
        }])
            ->where('type', 'bus')
            ->where('status', 'available')
            ->orderBy('name')
            ->get();

        $schedules = Schedule::with(['vehicle', 'route'])
            ->where('status', 'scheduled')
            ->where('departure_at', '>=', now())
            ->orderBy('departure_at')
            ->get();

        $bookedSeatsBySchedule = BookingSeat::whereIn('schedule_id', $schedules->pluck('id'))
            ->whereHas('booking', function ($query) {
                $query->whereIn('booking_status', ['pending', 'confirmed'])
                    ->where('trip_status', '!=', 'cancelled');
            })
            ->get()
            ->groupBy('schedule_id')
            ->map(fn ($items) => $items->pluck('seat_id')->values()->all())
            ->toArray();

        $captchaQuestion = $this->generateCaptchaChallenge($request);

        return view('customer.booking', compact(
            'cars',
            'buses',
            'schedules',
            'bookedSeatsBySchedule',
            'captchaQuestion'
        ));
    }

    public function store(Request $request)
    {
        $rules = [
            'service_type' => ['required', 'in:car,bus'],
            'vehicle_id' => ['required', 'exists:vehicles,id'],
            'schedule_id' => [
                'nullable',
                'required_if:service_type,bus',
                'exists:schedules,id',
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
                'after_or_equal:rental_start_date',
            ],
            'total_passengers' => ['nullable', 'integer', 'min:1'],
            'seat_ids' => ['nullable', 'array', 'min:1'],
            'seat_ids.*' => ['required', 'integer', 'distinct', 'exists:seats,id'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];

        if (!$request->expectsJson()) {
            $rules['captcha_answer'] = ['required', 'string', 'max:10'];
        }

        $validated = $request->validate($rules);

        if (!$request->expectsJson()) {
            $expectedAnswer = (string) $request->session()->pull('booking_captcha_answer', '');
            if ($expectedAnswer === '' || trim((string) $validated['captcha_answer']) !== $expectedAnswer) {
                throw ValidationException::withMessages([
                    'captcha_answer' => 'Jawaban verifikasi keamanan (CAPTCHA) tidak sesuai. Silakan coba lagi.',
                ]);
            }
        }

        [$booking, $vehicle] = DB::transaction(function () use ($validated) {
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

                if ($schedule->departure_at && Carbon::parse($schedule->departure_at)->isPast()) {
                    throw ValidationException::withMessages([
                        'schedule_id' => 'Jadwal keberangkatan sudah berlalu.',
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

                // Hapus baris booking_seats lama yang berasal dari booking batal/kedaluwarsa agar kursi bisa dipakai ulang
                BookingSeat::where('schedule_id', $schedule->id)
                    ->whereIn('seat_id', $seatIds)
                    ->whereHas('booking', function ($query) {
                        $query->whereIn('booking_status', ['cancelled', 'expired'])
                            ->orWhere('trip_status', 'cancelled');
                    })
                    ->delete();

                $alreadyBooked = BookingSeat::where('schedule_id', $schedule->id)
                    ->whereIn('seat_id', $seatIds)
                    ->whereHas('booking', function ($query) {
                        $query->whereIn('booking_status', [
                            'pending',
                            'confirmed',
                        ])->where('trip_status', '!=', 'cancelled');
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
                $startDate = Carbon::parse($validated['rental_start_date'])->startOfDay();
                $endDate = Carbon::parse(
                    $validated['rental_end_date'] ?? $validated['rental_start_date']
                )->startOfDay();

                $days = $startDate->diffInDays($endDate) + 1;

                $overlappingBooking = Booking::where('vehicle_id', $vehicle->id)
                    ->where('service_type', 'car')
                    ->whereIn('booking_status', [
                        'pending',
                        'confirmed',
                    ])
                    ->where('trip_status', '!=', 'cancelled')
                    ->whereDate('rental_start_date', '<=', $endDate->toDateString())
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

            do {
                $bookingCode = 'BK-' .
                    now()->format('Ymd') .
                    '-' .
                    strtoupper(Str::random(4));
            } while (Booking::where('booking_code', $bookingCode)->exists());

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

            if ($validated['service_type'] === 'bus') {
                foreach ($seatIds as $seatId) {
                    BookingSeat::create([
                        'booking_id' => $booking->id,
                        'seat_id' => $seatId,
                        'schedule_id' => $schedule->id,
                    ]);
                }
            }

            return [$booking, $vehicle];
        });

        $whatsappMessage = $this->buildWhatsappMessage('booking_created', $booking);

        $payload = [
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
                'whatsapp_message' => $whatsappMessage,
            ],
        ];

        if ($request->expectsJson()) {
            return response()->json($payload, 201);
        }

        return redirect()
            ->route('bookings.check.form', ['booking_code' => $booking->booking_code])
            ->with('success', 'Pemesanan berhasil dibuat! Simpan kode booking Anda: ' . $booking->booking_code)
            ->with('booking_data', $payload['data'])
            ->with('whatsapp_message', $whatsappMessage);
    }
}