<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Operasional Pemesanan &amp; Pembayaran - Admin</title>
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
            padding-bottom: 16px;
            margin-bottom: 18px;
            border-bottom: 1px solid #e5e7eb;
        }
        .nav-links {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            align-items: center;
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
        .alert-success {
            background: #ecfdf5;
            border: 1px solid #34d399;
            color: #065f46;
            padding: 10px 12px;
            border-radius: 6px;
            margin-bottom: 14px;
            font-size: 13px;
        }
        .alert-error {
            background: #fef2f2;
            border: 1px solid #f87171;
            color: #991b1b;
            padding: 10px 12px;
            border-radius: 6px;
            margin-bottom: 14px;
            font-size: 13px;
        }
        .wa-box {
            background: #f0fdf4;
            border: 1px solid #86efac;
            color: #14532d;
            padding: 12px;
            border-radius: 6px;
            margin-bottom: 16px;
            white-space: pre-line;
            font-size: 13px;
        }
        .btn {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 5px;
            text-decoration: none;
            font-size: 12px;
            border: none;
            cursor: pointer;
            white-space: nowrap;
        }
        .btn-md {
            padding: 8px 14px;
            font-size: 13px;
        }
        .btn-primary {
            background: #2563eb;
            color: #ffffff;
        }
        .btn-success {
            background: #16a34a;
            color: #ffffff;
        }
        .btn-secondary {
            background: #374151;
            color: #ffffff;
        }
        select {
            padding: 5px 8px;
            border: 1px solid #cbd5e1;
            border-radius: 4px;
            font-size: 12px;
        }
        .inline-form {
            display: inline-flex;
            gap: 6px;
            align-items: center;
            flex-wrap: nowrap;
        }
    </style>
</head>
<body>
<div class="container">
    <div class="top-bar">
        <div class="nav-links">
            <a href="{{ route('admin.operations.index') }}" class="active">Operasional</a>
            <a href="{{ route('admin.vehicles.index') }}">Kendaraan</a>
            <a href="{{ route('admin.schedules.index') }}">Jadwal &amp; Kursi</a>
            <a href="{{ route('admin.routes.index') }}">Rute</a>
            <a href="{{ route('admin.reports.index') }}">Laporan</a>
            <a href="{{ route('admin.whatsapp-templates.index') }}">Template WA</a>
        </div>
        <form action="{{ route('admin.logout') }}" method="POST" style="display:inline;">
            @csrf
            <button type="submit" class="btn btn-md btn-secondary">Keluar</button>
        </form>
    </div>

    <div class="page-header">
        <h1>Operasional Pemesanan &amp; Verifikasi Pembayaran</h1>
    </div>

    @if (session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert-error">
            <ul style="margin: 0 0 0 18px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if (session('whatsapp_message'))
        <div class="wa-box">
            <strong>Pesan Konfirmasi WhatsApp Siap Dikirim:</strong>
            <div id="waMessageText" style="margin-top: 6px;">{{ session('whatsapp_message') }}</div>
            <div style="margin-top: 8px;">
                <button type="button" class="btn btn-secondary" onclick="copyWaMessage()">Salin Pesan</button>
            </div>
        </div>
    @endif

    <h3 style="margin: 0 0 8px;">Daftar Pembayaran</h3>
    <table>
        <thead>
            <tr>
                <th>Kode Booking</th>
                <th>Pelanggan / WA</th>
                <th>Nominal</th>
                <th>Bukti</th>
                <th>Status Bayar</th>
                <th>Aksi Verifikasi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($payments as $payment)
                @php
                    $booking = $payment->booking;
                    $rawWa = preg_replace('/\D+/', '', (string) optional($booking)->whatsapp_number);
                    if (str_starts_with($rawWa, '0')) {
                        $rawWa = '62' . substr($rawWa, 1);
                    } elseif (str_starts_with($rawWa, '8')) {
                        $rawWa = '62' . $rawWa;
                    }
                    $paymentStatusLabels = [
                        'pending' => 'Menunggu',
                        'verified' => 'Terverifikasi',
                        'rejected' => 'Ditolak',
                    ];
                    $paymentStatusText = $paymentStatusLabels[strtolower((string) $payment->status)] ?? ucfirst((string) $payment->status);
                @endphp
                <tr>
                    <td>{{ optional($booking)->booking_code ?? '-' }}</td>
                    <td>
                        {{ optional($booking)->customer_name ?? '-' }}<br>
                        <small>{{ optional($booking)->whatsapp_number ?? '-' }}</small>
                        @if ($rawWa !== '')
                            <br>
                            <a href="https://wa.me/{{ $rawWa }}" target="_blank" rel="noopener noreferrer">Buka Chat WA</a>
                        @endif
                    </td>
                    <td>Rp {{ number_format((float) $payment->amount, 0, ',', '.') }}</td>
                    <td>
                        @if ($payment->proof_path)
                            <a href="{{ route('admin.payments.show-proof', $payment) }}" target="_blank" rel="noopener noreferrer" class="btn btn-primary">Lihat Bukti</a>
                        @else
                            -
                        @endif
                    </td>
                    <td>{{ $paymentStatusText }}</td>
                    <td>
                        @if ($payment->status === 'pending')
                            <form action="{{ route('admin.payments.update-status', $payment) }}" method="POST" class="inline-form">
                                @csrf
                                @method('PATCH')
                                <select name="status" required>
                                    <option value="verified">Terverifikasi (Terima)</option>
                                    <option value="rejected">Ditolak (Tolak)</option>
                                </select>
                                <button type="submit" class="btn btn-success">Proses</button>
                            </form>
                        @else
                            Sudah diproses
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">Belum ada data pembayaran.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div style="margin-top: 10px;">
        {{ $payments->links() }}
    </div>

    <h3 style="margin: 28px 0 8px;">Daftar Pemesanan &amp; Status Perjalanan</h3>
    <table>
        <thead>
            <tr>
                <th>Kode Booking</th>
                <th>Pelanggan</th>
                <th>Kendaraan</th>
                <th>Tanggal</th>
                <th>Total</th>
                <th>Status Pemesanan</th>
                <th>Status Perjalanan</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($bookings as $booking)
                @php
                    $bookingStatusOptions = [
                        'pending' => 'Menunggu',
                        'confirmed' => 'Dikonfirmasi',
                        'cancelled' => 'Dibatalkan',
                        'expired' => 'Kedaluwarsa',
                    ];
                    $tripOptions = [
                        'not_started' => 'Belum Mulai',
                        'ongoing' => 'Sedang Berjalan',
                        'completed' => 'Selesai',
                        'cancelled' => 'Dibatalkan',
                    ];
                    $serviceTypeLabels = [
                        'car' => 'Mobil',
                        'bus' => 'Bus',
                    ];
                    $serviceTypeText = $serviceTypeLabels[strtolower((string) $booking->service_type)] ?? strtoupper((string) $booking->service_type);
                @endphp
                <tr>
                    <td>{{ $booking->booking_code }}</td>
                    <td>
                        {{ $booking->customer_name }}<br>
                        <small>{{ $booking->whatsapp_number }}</small>
                    </td>
                    <td>{{ optional($booking->vehicle)->name ?? '-' }} ({{ $serviceTypeText }})</td>
                    <td>
                        {{ \Illuminate\Support\Carbon::parse($booking->rental_start_date)->format('d-m-Y') }}
                        s/d
                        {{ \Illuminate\Support\Carbon::parse($booking->rental_end_date)->format('d-m-Y') }}
                    </td>
                    <td>Rp {{ number_format((float) $booking->total_amount, 0, ',', '.') }}</td>
                    <td>
                        <form action="{{ route('admin.bookings.update-status', $booking) }}" method="POST" class="inline-form">
                            @csrf
                            @method('PATCH')
                            <select name="booking_status" required>
                                @foreach ($bookingStatusOptions as $statusValue => $statusLabel)
                                    <option value="{{ $statusValue }}" @selected($booking->booking_status === $statusValue)>
                                        {{ $statusLabel }}
                                    </option>
                                @endforeach
                            </select>
                            <button type="submit" class="btn btn-secondary">Ubah</button>
                        </form>
                    </td>
                    <td>
                        <form action="{{ route('admin.bookings.update-trip-status', $booking) }}" method="POST" class="inline-form">
                            @csrf
                            @method('PATCH')
                            <select name="trip_status" required>
                                @foreach ($tripOptions as $tripValue => $tripLabel)
                                    <option value="{{ $tripValue }}" @selected($booking->trip_status === $tripValue)>
                                        {{ $tripLabel }}
                                    </option>
                                @endforeach
                            </select>
                            <button type="submit" class="btn btn-primary">Perbarui</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">Belum ada data pemesanan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div style="margin-top: 10px;">
        {{ $bookings->links() }}
    </div>
</div>

<script>
    function copyWaMessage() {
        const el = document.getElementById('waMessageText');
        if (!el || !navigator.clipboard) return;
        navigator.clipboard.writeText(el.innerText.trim());
    }
</script>
</body>
</html>
