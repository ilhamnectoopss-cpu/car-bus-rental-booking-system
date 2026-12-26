<?php

namespace Database\Seeders;

use App\Models\Route;
use App\Models\Schedule;
use App\Models\Seat;
use App\Models\ServiceCategory;
use App\Models\Vehicle;
use App\Models\WhatsappTemplate;
use Illuminate\Database\Seeder;

class RentalSystemSeeder extends Seeder
{
    public function run(): void
    {
        $carCategory = ServiceCategory::updateOrCreate(
            ['name' => 'Rental Mobil Harian'],
            [
                'service_type' => 'car',
                'description' => 'Layanan sewa mobil harian untuk keperluan perjalanan pribadi maupun keluarga.',
                'is_active' => true,
            ]
        );

        $busCategory = ServiceCategory::updateOrCreate(
            ['name' => 'Bus Antar Kota'],
            [
                'service_type' => 'bus',
                'description' => 'Layanan perjalanan bus terjadwal dengan pemilihan nomor kursi.',
                'is_active' => true,
            ]
        );

        $routeOne = Route::updateOrCreate(
            [
                'origin' => 'Ponorogo',
                'destination' => 'Surabaya',
            ],
            [
                'pickup_location' => 'Terminal Seloaji Ponorogo',
                'dropoff_location' => 'Terminal Purabaya Bungurasih',
                'distance_km' => 195.00,
                'estimated_minutes' => 240,
                'ticket_price' => 110000.00,
                'is_active' => true,
            ]
        );

        $routeTwo = Route::updateOrCreate(
            [
                'origin' => 'Ponorogo',
                'destination' => 'Yogyakarta',
            ],
            [
                'pickup_location' => 'Alun-Alun Ponorogo',
                'dropoff_location' => 'Terminal Giwangan Yogyakarta',
                'distance_km' => 165.00,
                'estimated_minutes' => 210,
                'ticket_price' => 95000.00,
                'is_active' => true,
            ]
        );

        $car = Vehicle::updateOrCreate(
            ['plate_number' => 'AE 1234 AB'],
            [
                'category_id' => $carCategory->id,
                'type' => 'car',
                'name' => 'Toyota Avanza 1.5 G',
                'capacity' => 6,
                'price_per_day' => 350000.00,
                'facilities' => 'AC, Audio Bluetooth, Charger USB',
                'photo_path' => null,
                'status' => 'available',
            ]
        );

        $bus = Vehicle::updateOrCreate(
            ['plate_number' => 'AE 7890 CD'],
            [
                'category_id' => $busCategory->id,
                'type' => 'bus',
                'name' => 'Executive Bus 12 Seat',
                'capacity' => 12,
                'price_per_day' => 1800000.00,
                'facilities' => 'AC, Reclining Seat, Port Charger, Bagasi Luas',
                'photo_path' => null,
                'status' => 'available',
            ]
        );

        for ($i = 1; $i <= 12; $i++) {
            Seat::updateOrCreate(
                [
                    'vehicle_id' => $bus->id,
                    'seat_number' => 'S' . str_pad((string) $i, 2, '0', STR_PAD_LEFT),
                ],
                [
                    'seat_type' => $i <= 4 ? 'front' : 'standard',
                    'is_active' => true,
                ]
            );
        }

        Schedule::updateOrCreate(
            [
                'vehicle_id' => $bus->id,
                'route_id' => $routeOne->id,
                'departure_at' => '2026-12-27 08:00:00',
            ],
            [
                'arrival_at' => '2026-12-27 12:00:00',
                'price' => 110000.00,
                'status' => 'scheduled',
            ]
        );

        Schedule::updateOrCreate(
            [
                'vehicle_id' => $bus->id,
                'route_id' => $routeTwo->id,
                'departure_at' => '2026-12-28 09:00:00',
            ],
            [
                'arrival_at' => '2026-12-28 12:30:00',
                'price' => 95000.00,
                'status' => 'scheduled',
            ]
        );

        WhatsappTemplate::updateOrCreate(
            ['event_key' => 'booking_created'],
            [
                'title' => 'Konfirmasi Pemesanan Dibuat',
                'message_body' => 'Halo {customer_name}, pemesanan dengan kode {booking_code} telah tercatat. Total pembayaran: Rp{total_amount}.',
                'is_active' => true,
            ]
        );

        WhatsappTemplate::updateOrCreate(
            ['event_key' => 'booking_confirmed'],
            [
                'title' => 'Konfirmasi Pembayaran & Tiket',
                'message_body' => 'Halo {customer_name}, pembayaran untuk kode booking {booking_code} sudah terverifikasi. Pesanan Anda telah dikonfirmasi.',
                'is_active' => true,
            ]
        );
    }
}
