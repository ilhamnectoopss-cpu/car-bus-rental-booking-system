<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Rute - Admin</title>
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
        .btn-sm {
            padding: 5px 10px;
            font-size: 12px;
        }
        .btn-primary {
            background: #2563eb;
            color: #ffffff;
        }
        .btn-danger {
            background: #dc2626;
            color: #ffffff;
        }
        .btn-light {
            background: #e5e7eb;
            color: #1f2937;
        }
        .actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 20px;
            padding-top: 16px;
            border-top: 1px solid #e5e7eb;
        }
        .row-actions {
            display: flex;
            gap: 6px;
            flex-wrap: wrap;
            align-items: center;
        }
    </style>
</head>
<body>
<div class="container">
    <div class="nav-links">
        <a href="{{ route('admin.operations.index') }}">Operasional</a>
        <a href="{{ route('admin.vehicles.index') }}">Kendaraan</a>
        <a href="{{ route('admin.schedules.index') }}">Jadwal &amp; Kursi</a>
        <a href="{{ route('admin.routes.index') }}" class="active">Rute</a>
        <a href="{{ route('admin.reports.index') }}">Laporan</a>
        <a href="{{ route('admin.whatsapp-templates.index') }}">Template WA</a>
    </div>

    <div class="page-header">
        <h1>Kelola Rute Perjalanan</h1>
        <a href="{{ route('admin.routes.create') }}" class="btn btn-primary">+ Tambah Rute</a>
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

    <table>
        <thead>
            <tr>
                <th>Asal - Tujuan</th>
                <th>Titik Jemput / Turun</th>
                <th>Jarak &amp; Estimasi</th>
                <th>Harga Tiket</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($routes as $route)
                <tr>
                    <td><strong>{{ $route->origin }}</strong> &rarr; <strong>{{ $route->destination }}</strong></td>
                    <td>
                        <div>Jemput: {{ $route->pickup_location ?: '-' }}</div>
                        <div>Turun: {{ $route->dropoff_location ?: '-' }}</div>
                    </td>
                    <td>
                        <div>Jarak: {{ $route->distance_km !== null ? number_format((float) $route->distance_km, 1, ',', '.') . ' km' : '-' }}</div>
                        <div>Estimasi: {{ $route->estimated_minutes ? $route->estimated_minutes . ' menit' : '-' }}</div>
                    </td>
                    <td>Rp {{ number_format((float) $route->ticket_price, 0, ',', '.') }}</td>
                    <td>{{ $route->is_active ? 'Aktif' : 'Nonaktif' }}</td>
                    <td>
                        <div class="row-actions">
                            <a href="{{ route('admin.routes.edit', $route) }}" class="btn btn-sm btn-primary">Edit</a>
                            <form action="{{ route('admin.routes.destroy', $route) }}" method="POST" onsubmit="return confirm('Hapus rute ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">Belum ada data rute perjalanan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div style="margin-top: 14px;">
        {{ $routes->links() }}
    </div>

    <div class="actions">
        <a href="{{ route('admin.schedules.index') }}" class="btn btn-light">&larr; Kembali ke Jadwal &amp; Kursi</a>
        <a href="{{ route('admin.reports.index') }}" class="btn btn-primary">Selanjutnya: Laporan &rarr;</a>
    </div>
</div>
</body>
</html>