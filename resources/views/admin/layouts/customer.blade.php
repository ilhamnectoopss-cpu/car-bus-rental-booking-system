<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Pemesanan Kendaraan') - Rent-in Car &amp; Bus</title>
    <style>
        html {
            font-size: 16px;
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
            padding-bottom: 14px;
        }
        .nav-actions {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
            align-items: center;
        }
        .btn {
            display: inline-block;
            padding: 7px 12px;
            border-radius: 5px;
            text-decoration: none;
            font-size: 13px;
            border: none;
            cursor: pointer;
            font-weight: 500;
        }
        .btn-primary { background: #2563eb; color: #ffffff; }
        .btn-secondary { background: #374151; color: #ffffff; }
        .btn-light { background: #e5e7eb; color: #1f2937; }
        .alert-success {
            background: #ecfdf5;
            border: 1px solid #34d399;
            color: #065f46;
            padding: 12px;
            border-radius: 6px;
            margin-bottom: 16px;
            font-size: 13px;
        }
        .alert-error {
            background: #fef2f2;
            border: 1px solid #f87171;
            color: #991b1b;
            padding: 12px;
            border-radius: 6px;
            margin-bottom: 16px;
            font-size: 13px;
        }
        @media print {
            .no-print { display: none !important; }
            body { background: #ffffff; margin: 0; }
            .container { box-shadow: none; max-width: 100%; }
        }
    </style>
    @stack('styles')
</head>
<body>
<div class="container">
    <div class="top-bar no-print">
        <div>
            <h1 style="margin: 0; font-size: 24px;">@yield('heading', 'Rent-in Car &amp; Bus')</h1>
            <p style="margin: 4px 0 0; color: #4b5563;">@yield('subheading', 'Sistem Pemesanan Mobil &amp; Bus Online')</p>
        </div>
        <div class="nav-actions">
            @yield('top_actions')
        </div>
    </div>

    @if (session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert-error no-print">
            <strong>Periksa kembali input Anda:</strong>
            <ul style="margin: 6px 0 0 18px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @yield('content')
</div>
@stack('scripts')
</body>
</html>
