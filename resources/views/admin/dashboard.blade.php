<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Rent-in Car &amp; Bus</title>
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
            background: #f5f7fa;
            color: #1f2937;
            margin: 24px;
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
            margin-bottom: 20px;
            border-bottom: 1px solid #e5e7eb;
        }
        .brand {
            font-size: 18px;
            font-weight: bold;
            color: #111827;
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
        .top-right {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 13px;
        }
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 20px;
        }
        .page-header h1 {
            margin: 0 0 4px;
            font-size: 24px;
            color: #111827;
        }
        .page-header p {
            margin: 0;
            color: #4b5563;
            font-size: 14px;
        }
        .section-title {
            margin: 0 0 12px;
            font-size: 16px;
            color: #111827;
        }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 16px;
            margin-bottom: 24px;
        }
        .stat-card {
            background: #ffffff;
            padding: 18px;
            border-radius: 8px;
            border: 1px solid #e5e7eb;
        }
        .stat-label {
            color: #4b5563;
            font-size: 13px;
            margin-bottom: 8px;
        }
        .stat-value {
            font-size: 22px;
            font-weight: bold;
            color: #111827;
        }
        .nav-box {
            background: #f9fafb;
            padding: 18px;
            border-radius: 8px;
            border: 1px solid #e5e7eb;
        }
        .nav-box h3 {
            margin: 0 0 6px;
            font-size: 16px;
            color: #111827;
        }
        .nav-box p {
            margin: 0 0 14px;
            color: #4b5563;
            font-size: 13px;
        }
        .actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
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
        .btn-secondary {
            background: #374151;
            color: #ffffff;
        }
        @media (max-width: 768px) {
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }
        @media (max-width: 540px) {
            .stats-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
<div class="container">
    <div class="top-bar">
        <div class="brand">Rent-in Admin</div>

        <div class="nav-links">
            <a href="{{ route('admin.operations.index') }}">Operasional</a>
            <a href="{{ route('admin.vehicles.index') }}">Kendaraan</a>
            <a href="{{ route('admin.schedules.index') }}">Jadwal &amp; Kursi</a>
            <a href="{{ route('admin.reports.index') }}">Laporan</a>
            <a href="{{ route('admin.whatsapp-templates.index') }}">Template WA</a>
        </div>

        <div class="top-right">
            <span>{{ auth()->user()->name ?? 'Admin' }}</span>
            <form action="{{ route('admin.logout') }}" method="POST" style="display:inline;">
                @csrf
                <button type="submit" class="btn btn-secondary">Logout</button>
            </form>
        </div>
    </div>

    <div class="page-header">
        <div>
            <h1>Dashboard</h1>
            <p>Selamat datang, {{ auth()->user()->name ?? 'Admin' }}. Berikut ringkasan aktivitas sistem rental.</p>
        </div>
    </div>

    <h2 class="section-title">Statistik Sistem</h2>

    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-label">Total Kendaraan</div>
            <div class="stat-value">{{ $totalVehicles }}</div>
        </div>

        <div class="stat-card">
            <div class="stat-label">Total Pemesanan</div>
            <div class="stat-value">{{ $totalBookings }}</div>
        </div>

        <div class="stat-card">
            <div class="stat-label">Booking Menunggu Konfirmasi</div>
            <div class="stat-value">{{ $pendingBookings }}</div>
        </div>

        <div class="stat-card">
            <div class="stat-label">Booking Dikonfirmasi</div>
            <div class="stat-value">{{ $confirmedBookings }}</div>
        </div>

        <div class="stat-card">
            <div class="stat-label">Pembayaran Menunggu Verifikasi</div>
            <div class="stat-value">{{ $pendingPayments }}</div>
        </div>

        <div class="stat-card">
            <div class="stat-label">Total Pendapatan Terverifikasi</div>
            <div class="stat-value">Rp {{ number_format((float) $totalRevenue, 0, ',', '.') }}</div>
        </div>
    </div>

    <div class="nav-box">
        <h3>Alur Navigasi Administrator</h3>
        <p>Kembali ke halaman depan pelanggan atau lanjutkan ke operasional pembayaran dan perjalanan.</p>
        <div class="actions">
            <a href="{{ route('customer.home') }}" class="btn btn-light">&larr; Kembali ke Halaman Pelanggan</a>
            <a href="{{ route('admin.operations.index') }}" class="btn btn-primary">Selanjutnya: Kelola Pembayaran &amp; Perjalanan &rarr;</a>
        </div>
    </div>
</div>
</body>
</html>
