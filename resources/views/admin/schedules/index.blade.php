<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Jadwal &amp; Kursi - Admin</title>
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
        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 18px;
        }
        .top-bar h1 {
            margin: 0;
            font-size: 24px;
            color: #111827;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 12px;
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
        .btn {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 5px;
            text-decoration: none;
            font-size: 12px;
            border: none;
            cursor: pointer;
        }
        .btn-md {
            padding: 8px 14px;
            font-size: 13px;
        }
        .btn-primary {
            background: #2563eb;
            color: #ffffff;
        }
        .btn-warning {
            background: #d97706;
            color: #ffffff;
        }
        .btn-danger {
            background: #dc2626;
            color: #ffffff;
        }
    </style>
</head>
<body>
<div class="container">
    <div class="nav-links">
        <a href="{{ route('admin.operations.index') }}">Operasional</a>
        <a href="{{ route('admin.vehicles.index') }}">Kendaraan</a>
        <a href="{{ route('admin.schedules.index') }}" class="active">Jadwal &amp; Kursi</a>
        <a href="{{ route('admin.reports.index') }}">Laporan</a>
        <a href="{{ route('admin.whatsapp-templates.index') }}">Template WA</a>
    </div>

    <div class="top-bar">
        <h1>Jadwal Keberangkatan Bus</h1>
        <a href="{{ route('admin.schedules.create') }}" class="btn btn-md btn-primary">+ Tambah Jadwal</a>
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

    @php
        $scheduleStatusLabels = [
            'scheduled' => 'Terjadwal',
            'departed' => 'Berangkat',
            'completed' => 'Selesai',
            'cancelled' => 'Dibatalkan',
        ];
    @endphp

    <table>
        <thead>
            <tr>
                <th>Bus</th>
                <th>Rute</th>
                <th>Berangkat</th>
                <th>Tiba</th>
                <th>Harga / Kursi</th>
                <th>Jumlah Kursi</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($schedules as $schedule)
                @php
                    $statusKey = strtolower((string) $schedule->status);
                @endphp
                <tr>
                    <td>{{ optional($schedule->vehicle)->name ?? '-' }}</td>
                    <td>
                        @if ($schedule->route)
                            {{ $schedule->route->origin ?? '' }} - {{ $schedule->route->destination ?? '' }}
                        @else
                            Rute #{{ $schedule->route_id }}
                        @endif
                    </td>
                    <td>{{ optional($schedule->departure_at)->format('d/m/Y H:i') }}</td>
                    <td>{{ optional($schedule->arrival_at)->format('d/m/Y H:i') ?? '-' }}</td>
                    <td>Rp {{ number_format((float) $schedule->price, 0, ',', '.') }}</td>
                    <td>{{ optional($schedule->vehicle)->seats ? $schedule->vehicle->seats->count() : 0 }}</td>
                    <td>{{ $scheduleStatusLabels[$statusKey] ?? ucfirst((string) $schedule->status) }}</td>
                    <td>
                        <a href="{{ route('admin.schedules.edit', $schedule) }}" class="btn btn-warning">Edit &amp; Kursi</a>
                        <form action="{{ route('admin.schedules.destroy', $schedule) }}" method="POST" style="display:inline;" onsubmit="return confirm('Hapus jadwal ini?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8">Belum ada jadwal keberangkatan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div style="margin-top: 14px;">
        {{ $schedules->links() }}
    </div>
</div>
</body>
</html>
