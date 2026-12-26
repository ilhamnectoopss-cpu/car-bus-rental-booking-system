
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard Admin | Rent-in</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f4f5f7;
            margin: 0;
            color: #222;
        }

        .navbar {
            background: #fff;
            padding: 18px 35px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #eee;
        }

        .brand {
            font-size: 21px;
            font-weight: bold;
        }

        .navbar-right {
            display: flex;
            align-items: center;
            gap: 18px;
        }

        .logout-btn {
            background: #222;
            color: white;
            border: none;
            padding: 10px 17px;
            border-radius: 6px;
            cursor: pointer;
        }

        .container {
            max-width: 1200px;
            margin: 35px auto;
            padding: 0 25px;
        }

        .welcome {
            margin-bottom: 30px;
        }

        .welcome h1 {
            margin-bottom: 8px;
        }

        .welcome p {
            color: #777;
        }

        .section-title {
            margin-bottom: 18px;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }

        .stat-card {
            background: white;
            padding: 24px;
            border-radius: 10px;
            border: 1px solid #eee;
        }

        .stat-card p {
            color: #777;
            font-size: 14px;
            margin: 0 0 15px;
        }

        .stat-card h2 {
            font-size: 27px;
            margin: 0;
        }

        .navigation {
            background: white;
            padding: 25px;
            border-radius: 10px;
            margin-top: 30px;
            border: 1px solid #eee;
        }

        .navigation p {
            color: #777;
            font-size: 14px;
        }

        @media (max-width: 768px) {
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .navbar {
                padding: 18px;
            }
        }

        @media (max-width: 480px) {
            .stats-grid {
                grid-template-columns: 1fr;
            }

            .navbar-right {
                gap: 8px;
            }

            .container {
                padding: 0 15px;
            }
        }
    </style>
</head>

<body>

    <nav class="navbar">
        <div class="brand">Rent-in Admin</div>

        <div class="navbar-right">
            <span>{{ auth()->user()->name }}</span>

            <form action="{{ route('admin.logout') }}" method="POST">
                @csrf
                <button type="submit" class="logout-btn">
                    Logout
                </button>
            </form>
        </div>
    </nav>

    <main class="container">

        <div class="welcome">
            <h1>Dashboard</h1>
            <p>
                Selamat datang, {{ auth()->user()->name }}.
                Berikut ringkasan aktivitas sistem rental.
            </p>
        </div>

        <h3 class="section-title">Statistik Sistem</h3>

        <div class="stats-grid">

            <div class="stat-card">
                <p>Total Kendaraan</p>
                <h2>{{ $totalVehicles }}</h2>
            </div>

            <div class="stat-card">
                <p>Total Pemesanan</p>
                <h2>{{ $totalBookings }}</h2>
            </div>

            <div class="stat-card">
                <p>Booking Menunggu Konfirmasi</p>
                <h2>{{ $pendingBookings }}</h2>
            </div>

            <div class="stat-card">
                <p>Booking Dikonfirmasi</p>
                <h2>{{ $confirmedBookings }}</h2>
            </div>

            <div class="stat-card">
                <p>Pembayaran Menunggu Verifikasi</p>
                <h2>{{ $pendingPayments }}</h2>
            </div>

            <div class="stat-card">
                <p>Total Pendapatan Terverifikasi</p>
                <h2>
                    Rp {{ number_format((float) $totalRevenue, 0, ',', '.') }}
                </h2>
            </div>

        </div>

        <div class="navigation">
    <h3>Menu Administrator</h3>

    <p>
        Kelola pembayaran dan status perjalanan pelanggan.
    </p>

    <a href="{{ route('admin.operations.index') }}"
       style="
            display: inline-block;
            background: #222;
            color: white;
            padding: 12px 18px;
            border-radius: 6px;
            text-decoration: none;
            margin-top: 10px;
       ">
        Kelola Pembayaran dan Perjalanan
    </a>
</div>
    </main>

</body>
</html>
