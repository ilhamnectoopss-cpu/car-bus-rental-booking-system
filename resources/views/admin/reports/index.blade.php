<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Transaksi &amp; Pendapatan - Admin Rent-in</title>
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
        .nav-links {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            align-items: center;
            margin-bottom: 16px;
            padding-bottom: 12px;
            border-bottom: 1px solid #e5e7eb;
        }
        .nav-links a {
            padding: 6px 10px;
            border-radius: 5px;
            color: #2563eb;
            text-decoration: none;
            font-size: 13px;
            background: #eff6ff;
        }
        .nav-links a.active {
            background: #2563eb;
            color: #ffffff;
            font-weight: bold;
        }
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 18px;
        }
        .page-header h1 {
            margin: 0;
            font-size: 24px;
            color: #111827;
        }
        .filter {
            display: flex;
            gap: 12px;
            align-items: end;
            flex-wrap: wrap;
            margin-bottom: 20px;
            background: #f9fafb;
            padding: 14px;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
        }
        .filter label {
            display: block;
            font-weight: bold;
            margin-bottom: 6px;
            font-size: 13px;
        }
        .filter input[type="date"] {
            padding: 8px 10px;
            border: 1px solid #cbd5e1;
            border-radius: 4px;
            font-size: 13px;
        }
        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(190px, 1fr));
            gap: 12px;
            margin-bottom: 24px;
        }
        .stat-card {
            background: #ffffff;
            padding: 16px;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
        }
        .stat-label {
            font-size: 13px;
            color: #4b5563;
            margin-bottom: 6px;
        }
        .stat-value {
            font-size: 20px;
            font-weight: bold;
            color: #111827;
        }
        h3 {
            margin: 24px 0 10px;
            font-size: 16px;
            color: #111827;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background: #ffffff;
            margin-bottom: 12px;
        }
        th, td {
            padding: 8px 10px;
            border: 1px solid #e5e7eb;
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
        .btn-light {
            background: #e5e7eb;
            color: #1f2937;
        }
    </style>
</head>
<body>
<div class="container">
    <div class="nav-links">
        <a href="{{ route('admin.operations.index') }}">Operasional</a>
        <a href="{{ route('admin.vehicles.index') }}">Kendaraan</a>
        <a href="{{ route('admin.schedules.index') }}">Jadwal &amp; Kursi</a>
        <a href="{{ route('admin.reports.index') }}" class="active">Laporan</a>
        <a href="{{ route('admin.whatsapp-templates.index') }}">Template WA</a>
    </div>

    <div class="page-header">
        <h1>Laporan Transaksi &amp; Pendapatan</h1>
    </div>

    <form method="GET" action="{{ route('admin.reports.index') }}" class="filter">
        <div>
            <label for="from_date">Dari Tanggal</label>
            <input type="date" id="from_date" name="from_date" value="{{ $fromDate }}">
        </div>
        <div>
            <label for="to_date">Sampai Tanggal</label>
            <input type="date" id="to_date" name="to_date" value="{{ $toDate }}">
        </div>
        <button type="submit" class="btn btn-primary">Filter</button>
        <a href="{{ route('admin.reports.index') }}" class="btn btn-light">Atur Ulang</a>
    </form>

    <div class="stats">
        <div class="stat-card">
            <div class="stat-label">Total Pemesanan</div>
            <div class="stat-value">{{ $totalBookings }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Pesanan Dikonfirmasi</div>
            <div class="stat-value">{{ $confirmedBookings }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Pesanan Menunggu</div>
            <div class="stat-value">{{ $pendingBookings }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Pendapatan Terverifikasi</div>
            <div class="stat-value">Rp {{ number_format((float) $totalRevenue, 0, ',', '.') }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Pembayaran Menunggu</div>
            <div class="stat-value">Rp {{ number_format((float) $pendingRevenue, 0, ',', '.') }}</div>
        </div>
    </div>

    @php
        $serviceTypeLabels = [
            'car' => 'Mobil',
            'bus' => 'Bus',
        ];
        $bookingStatusLabels = [
            'confirmed' => 'Dikonfirmasi',
            'pending' => 'Menunggu',
            'cancelled' => 'Dibatalkan',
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
        ];
    @endphp

    <h3>Data Pemesanan &amp; Pelanggan</h3>
    <table>
        <thead>
            <tr>
                <th>Kode Booking</th>
                <th>Pelanggan</th>
                <th>No. WhatsApp</th>
                <th>Layanan</th>
                <th>Kendaraan</th>
                <th>Status Pesanan</th>
                <th>Status Perjalanan</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($bookings as $booking)
                @php
                    $serviceKey = strtolower((string) $booking->service_type);
                    $bookingStatusKey = strtolower((string) $booking->booking_status);
                    $tripStatusKey = strtolower((string) $booking->trip_status);
                @endphp
                <tr>
                    <td>{{ $booking->booking_code }}</td>
                    <td>{{ $booking->customer_name }}</td>
                    <td>{{ $booking->whatsapp_number }}</td>
                    <td>{{ $serviceTypeLabels[$serviceKey] ?? ucfirst((string) $booking->service_type) }}</td>
                    <td>{{ $booking->vehicle->name ?? '-' }}</td>
                    <td>{{ $bookingStatusLabels[$bookingStatusKey] ?? ucfirst((string) $booking->booking_status) }}</td>
                    <td>{{ $tripStatusLabels[$tripStatusKey] ?? ucfirst((string) $booking->trip_status) }}</td>
                    <td>Rp {{ number_format((float) $booking->total_amount, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8">Belum ada data pemesanan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
    <div>{{ $bookings->links() }}</div>

    <h3>Riwayat Pembayaran</h3>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Kode Booking</th>
                <th>Metode</th>
                <th>Nominal</th>
                <th>Status</th>
                <th>Waktu Verifikasi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($payments as $payment)
                @php
                    $methodKey = strtolower((string) $payment->payment_method);
                    $paymentStatusKey = strtolower((string) $payment->status);
                @endphp
                <tr>
                    <td>#{{ $payment->id }}</td>
                    <td>{{ $payment->booking->booking_code ?? '-' }}</td>
                    <td>{{ $paymentMethodLabels[$methodKey] ?? ucwords(str_replace('_', ' ', (string) $payment->payment_method)) }}</td>
                    <td>Rp {{ number_format((float) $payment->amount, 0, ',', '.') }}</td>
                    <td>{{ $paymentStatusLabels[$paymentStatusKey] ?? ucfirst((string) $payment->status) }}</td>
                    <td>{{ $payment->verified_at ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">Belum ada data pembayaran.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
    <div>{{ $payments->links() }}</div>
</div>
</body>
</html>


