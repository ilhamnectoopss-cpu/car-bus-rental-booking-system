<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cek Status &amp; Pembayaran - Rent-in Car &amp; Bus</title>
    <style>
        html {
            font-size: 16px;
        }
        * {
            box-sizing: border-box;
        }
        body {
            font-family: Arial, sans-serif;
            font-size: 14px;
            line-height: 1.45;
            margin: 24px;
            background: #f5f7fa;
            color: #1f2937;
        }
        .container {
            max-width: 1140px;
            margin: 0 auto;
            background: #ffffff;
            padding: 24px;
            border-radius: 8px;
            border: 1px solid #e5e7eb;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        }
        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 20px;
            border-bottom: 1px solid #e5e7eb;
            padding-bottom: 16px;
        }
        .top-bar h1 {
            margin: 0;
            font-size: 24px;
            color: #111827;
        }
        .top-bar p {
            margin: 4px 0 0;
            color: #4b5563;
            font-size: 14px;
        }
        .nav-actions {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
            align-items: center;
        }
        .grid-2 {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 16px;
        }
        .form-group {
            margin-bottom: 14px;
        }
        label {
            display: block;
            font-weight: bold;
            margin-bottom: 6px;
            font-size: 13px;
        }
        input, select {
            width: 100%;
            padding: 8px 10px;
            border: 1px solid #cbd5e1;
            border-radius: 4px;
            font-size: 13px;
        }
        .alert-success {
            background: #ecfdf5;
            border: 1px solid #34d399;
            color: #065f46;
            padding: 10px 12px;
            border-radius: 6px;
            margin-bottom: 16px;
            font-size: 13px;
        }
        .alert-error {
            background: #fef2f2;
            border: 1px solid #f87171;
            color: #991b1b;
            padding: 10px 12px;
            border-radius: 6px;
            margin-bottom: 16px;
            font-size: 13px;
        }
        .box {
            border: 1px solid #e5e7eb;
            background: #ffffff;
            padding: 18px;
            border-radius: 8px;
            margin-top: 18px;
        }
        .wa-box {
            background: #f0fdf4;
            border: 1px solid #86efac;
            color: #14532d;
            padding: 12px;
            border-radius: 6px;
            margin-top: 12px;
            white-space: pre-line;
            font-size: 13px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th, td {
            border: 1px solid #e5e7eb;
            padding: 8px 10px;
            text-align: left;
            font-size: 13px;
            vertical-align: top;
        }
        th {
            background: #f3f4f6;
            color: #111827;
        }
        .btn {
            display: inline-block;
            padding: 8px 14px;
            border-radius: 5px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 500;
            border: none;
            cursor: pointer;
        }
        .btn-primary {
            background: #2563eb;
            color: #ffffff;
        }
        .btn-secondary {
            background: #374151;
            color: #ffffff;
        }
        .btn-light {
            background: #e5e7eb;
            color: #1f2937;
        }
        @media print {
            .no-print {
                display: none !important;
            }
            body {
                background: #ffffff;
                margin: 0;
            }
            .container {
                box-shadow: none;
                border: none;
                max-width: 100%;
            }
        }
    </style>
</head>
<body>
<div class="container">
    <div class="top-bar no-print">
        <div>
            <h1>Cek Pemesanan &amp; Pembayaran</h1>
            <p>Verifikasi menggunakan kode booking dan nomor WhatsApp aktif.</p>
        </div>
        <div class="nav-actions">
            <a href="{{ route('customer.home') }}" class="btn btn-light">Kembali ke Pemesanan</a>
            <a href="{{ route('admin.login') }}" class="btn btn-primary">Selanjutnya: Portal Admin</a>
        </div>
    </div>

    @if (session('success'))
        <div class="alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert-error no-print">
            <strong>Terjadi kendala:</strong>
            <ul style="margin:6px 0 0 18px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @php
        $bookingData = session('booking_data');
        $bookingDetail = session('booking_detail');
        $waMessage = session('whatsapp_message');
        $activeCode = old('booking_code', $bookingDetail['booking_code'] ?? ($bookingData['booking_code'] ?? ($prefillCode ?? '')));

        $serviceLabels = [
            'car' => 'Mobil',
            'bus' => 'Bus',
        ];
        $bookingTypeLabels = [
            'daily_rental' => 'Sewa Harian',
            'bus_seat' => 'Tiket Kursi Bus',
        ];
        $bookingStatusLabels = [
            'pending' => 'Menunggu Konfirmasi',
            'confirmed' => 'Dikonfirmasi',
            'cancelled' => 'Dibatalkan',
            'expired' => 'Kedaluwarsa',
        ];
        $tripStatusLabels = [
            'not_started' => 'Belum Mulai',
            'ongoing' => 'Sedang Berjalan',
            'completed' => 'Selesai',
            'cancelled' => 'Dibatalkan',
        ];
        $paymentMethodLabels = [
            'transfer_bank' => 'Transfer Bank',
            'bank_transfer' => 'Transfer Bank',
            'cash' => 'Tunai',
            'qris' => 'QRIS',
            'e_wallet' => 'E-Wallet',
        ];
        $paymentStatusLabels = [
            'pending' => 'Menunggu',
            'verified' => 'Terverifikasi',
            'rejected' => 'Ditolak',
            'refunded' => 'Dikembalikan',
        ];

        $formatDateId = function ($value, string $format = 'd-m-Y', string $fallback = '-'): string {
            if (empty($value)) {
                return $fallback;
            }
            try {
                return \Illuminate\Support\Carbon::parse($value)->timezone(config('app.timezone', 'Asia/Jakarta'))->format($format);
            } catch (\Throwable $e) {
                return (string) $value;
            }
        };
    @endphp

    @if ($bookingData)
        @php
            $newServiceKey = strtolower((string) ($bookingData['service_type'] ?? ''));
            $newBookingStatusKey = strtolower((string) ($bookingData['booking_status'] ?? ''));
            $newStartDate = $formatDateId($bookingData['rental_start_date'] ?? null);
            $newEndDate = $formatDateId($bookingData['rental_end_date'] ?? null);
        @endphp
        <div class="box">
            <h3 style="margin-top:0;">Ringkasan Pemesanan Baru</h3>
            <div><strong>Kode Booking:</strong> {{ $bookingData['booking_code'] }}</div>
            <div><strong>Nama Pelanggan:</strong> {{ $bookingData['customer_name'] }}</div>
            <div><strong>Layanan / Kendaraan:</strong> {{ $serviceLabels[$newServiceKey] ?? ucfirst($newServiceKey) }} - {{ $bookingData['vehicle']['name'] ?? '-' }}</div>
            <div><strong>Tanggal:</strong> {{ $newStartDate }} s/d {{ $newEndDate }}</div>
            <div><strong>Total Tagihan:</strong> Rp {{ number_format((float) $bookingData['total_amount'], 0, ',', '.') }}</div>
            <div><strong>Status Pemesanan:</strong> {{ $bookingStatusLabels[$newBookingStatusKey] ?? ucfirst($newBookingStatusKey) }}</div>
            @if ($waMessage)
                <div class="wa-box">
                    <strong>Informasi / Notifikasi WhatsApp:</strong>
                    <div>{{ $waMessage }}</div>
                </div>
            @endif
        </div>
    @endif

    <div class="box no-print">
        <h3 style="margin-top:0;">Form Pengecekan Status Pemesanan</h3>
        <form id="checkBookingForm" method="POST">
            @csrf
            <div class="grid-2">
                <div class="form-group">
                    <label for="check_booking_code">Kode Booking *</label>
                    <input type="text" name="booking_code" id="check_booking_code" value="{{ $activeCode }}" placeholder="Contoh: BK-20261227-ABCD" required>
                </div>

                <div class="form-group">
                    <label for="check_whatsapp_number">Nomor WhatsApp Terdaftar *</label>
                    <input type="text" name="whatsapp_number" id="check_whatsapp_number" value="{{ old('whatsapp_number') }}" placeholder="Contoh: 081234567890" required>
                </div>
            </div>
            <button type="submit" class="btn btn-primary">Cek Status Pemesanan</button>
        </form>
    </div>

    @if ($bookingDetail)
        @php
            $detailServiceKey = strtolower((string) ($bookingDetail['service_type'] ?? ''));
            $detailBookingTypeKey = strtolower((string) ($bookingDetail['booking_type'] ?? ''));
            $detailVehicleTypeKey = strtolower((string) ($bookingDetail['vehicle']['type'] ?? ''));
            $detailBookingStatusKey = strtolower((string) ($bookingDetail['booking_status'] ?? ''));
            $detailTripStatusKey = strtolower((string) ($bookingDetail['trip_status'] ?? ''));
            $detailStartDate = $formatDateId($bookingDetail['rental_start_date'] ?? null);
            $detailEndDate = $formatDateId($bookingDetail['rental_end_date'] ?? null);
            $detailDepartureAt = !empty($bookingDetail['schedule']['departure_at'] ?? null)
                ? $formatDateId($bookingDetail['schedule']['departure_at'], 'd-m-Y H:i')
                : null;

            $seatNumbers = [];
            if (!empty($bookingDetail['booking_seats']) && is_iterable($bookingDetail['booking_seats'])) {
                foreach ($bookingDetail['booking_seats'] as $bs) {
                    $num = $bs['seat']['seat_number'] ?? ($bs['seat_number'] ?? null);
                    if ($num) {
                        $seatNumbers[] = $num;
                    }
                }
            } elseif (!empty($bookingDetail['seats']) && is_iterable($bookingDetail['seats'])) {
                foreach ($bookingDetail['seats'] as $seat) {
                    $num = is_array($seat) ? ($seat['seat_number'] ?? null) : ($seat->seat_number ?? null);
                    if ($num) {
                        $seatNumbers[] = $num;
                    }
                }
            }
        @endphp
        <div class="box" id="digitalReceipt">
            <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px;">
                <h3 style="margin:0;">Bukti Pemesanan / Invoice / Tiket Digital</h3>
                <button type="button" class="btn btn-secondary no-print" onclick="window.print()">Cetak / Simpan Bukti</button>
            </div>
            <hr style="border:0; border-top:1px solid #e5e7eb; margin:12px 0;">

            <div class="grid-2">
                <div>
                    <div><strong>Kode Booking:</strong> {{ $bookingDetail['booking_code'] }}</div>
                    <div><strong>Nama Pelanggan:</strong> {{ $bookingDetail['customer_name'] }}</div>
                    <div><strong>Jenis Layanan:</strong> {{ $serviceLabels[$detailServiceKey] ?? ucfirst($detailServiceKey) }} &mdash; {{ $bookingTypeLabels[$detailBookingTypeKey] ?? ucwords(str_replace('_', ' ', $detailBookingTypeKey)) }}</div>
                    <div><strong>Kendaraan:</strong> {{ $bookingDetail['vehicle']['name'] ?? '-' }} ({{ $serviceLabels[$detailVehicleTypeKey] ?? ucfirst($detailVehicleTypeKey) }})</div>
                    @if (!empty($bookingDetail['route']))
                        <div><strong>Rute:</strong> {{ $bookingDetail['route']['origin'] ?? '-' }} &rarr; {{ $bookingDetail['route']['destination'] ?? '-' }}</div>
                    @endif
                    @if ($detailDepartureAt)
                        <div><strong>Jadwal Keberangkatan:</strong> {{ $detailDepartureAt }}</div>
                    @endif
                    @if (!empty($seatNumbers))
                        <div><strong>Nomor Kursi:</strong> {{ implode(', ', $seatNumbers) }}</div>
                    @endif
                </div>
                <div>
                    <div><strong>Tanggal Sewa / Berangkat:</strong> {{ $detailStartDate }} s/d {{ $detailEndDate }}</div>
                    <div><strong>Lokasi Jemput / Tujuan:</strong> {{ $bookingDetail['pickup_location'] ?? '-' }} / {{ $bookingDetail['dropoff_location'] ?? '-' }}</div>
                    <div><strong>Jumlah Penumpang / Kursi:</strong> {{ $bookingDetail['total_passengers'] }}</div>
                    <div><strong>Total Pembayaran:</strong> Rp {{ number_format((float) $bookingDetail['total_amount'], 0, ',', '.') }}</div>
                    <div><strong>Status Pemesanan:</strong> {{ $bookingStatusLabels[$detailBookingStatusKey] ?? ucfirst($detailBookingStatusKey) }}</div>
                    <div><strong>Status Perjalanan:</strong> {{ $tripStatusLabels[$detailTripStatusKey] ?? ucfirst($detailTripStatusKey) }}</div>
                </div>
            </div>

            <h4 style="margin:16px 0 6px;">Riwayat Pembayaran</h4>
            @if (!empty($bookingDetail['payments']) && count($bookingDetail['payments']) > 0)
                <table>
                    <thead>
                        <tr>
                            <th>Metode</th>
                            <th>Nominal</th>
                            <th>Status</th>
                            <th>Waktu Bayar</th>
                            <th>Waktu Verifikasi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($bookingDetail['payments'] as $payment)
                            @php
                                $methodKey = strtolower((string) ($payment['payment_method'] ?? ''));
                                $payStatusKey = strtolower((string) ($payment['status'] ?? ''));
                            @endphp
                            <tr>
                                <td>{{ $paymentMethodLabels[$methodKey] ?? ucwords(str_replace('_', ' ', $methodKey)) }}</td>
                                <td>Rp {{ number_format((float) $payment['amount'], 0, ',', '.') }}</td>
                                <td>{{ $paymentStatusLabels[$payStatusKey] ?? ucfirst($payStatusKey) }}</td>
                                <td>{{ $formatDateId($payment['paid_at'] ?? null, 'd-m-Y H:i') }}</td>
                                <td>{{ $formatDateId($payment['verified_at'] ?? null, 'd-m-Y H:i') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <p style="margin:6px 0 0; color:#4b5563;">Belum ada pembayaran yang tercatat untuk pemesanan ini.</p>
            @endif
        </div>

        @if ($bookingDetail['booking_status'] === 'pending')
            <div class="box no-print">
                <h3 style="margin-top:0;">Unggah Bukti Pembayaran (Transfer Manual)</h3>
                <form id="uploadPaymentForm" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="grid-2">
                        <div class="form-group">
                            <label for="payment_method">Metode Pembayaran *</label>
                            <select name="payment_method" id="payment_method" required>
                                <option value="transfer_bank">Transfer Bank (Manual)</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="amount">Nominal Pembayaran (Rp) *</label>
                            <input type="number" name="amount" id="amount" value="{{ old('amount', (float) $bookingDetail['total_amount']) }}" min="1" step="0.01" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="proof">File Bukti Pembayaran (JPG, JPEG, PNG, PDF - Maks. 5 MB) *</label>
                        <input type="file" name="proof" id="proof" accept=".jpg,.jpeg,.png,.pdf,image/jpeg,image/png,application/pdf" required>
                    </div>

                    <button type="submit" class="btn btn-primary">Kirim Bukti Pembayaran</button>
                </form>
            </div>
        @endif
    @endif
</div>

<script>
    const checkForm = document.getElementById('checkBookingForm');
    if (checkForm) {
        checkForm.addEventListener('submit', function () {
            const code = document.getElementById('check_booking_code').value.trim();
            this.action = "{{ url('/bookings') }}/" + encodeURIComponent(code) + "/check";
        });
    }

    const paymentForm = document.getElementById('uploadPaymentForm');
    if (paymentForm) {
        paymentForm.addEventListener('submit', function () {
            const code = "{{ $bookingDetail['booking_code'] ?? '' }}";
            this.action = "{{ url('/bookings') }}/" + encodeURIComponent(code) + "/payments";
        });
    }
</script>
</body>
</html>
