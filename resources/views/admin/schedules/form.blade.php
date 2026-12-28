<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $isEdit ? 'Edit Jadwal & Kursi' : 'Tambah Jadwal' }} - Admin</title>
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
        .actions {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 20px;
            padding-top: 16px;
            border-top: 1px solid #e5e7eb;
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

    <div class="page-header">
        <h1>{{ $isEdit ? 'Edit Jadwal & Kursi Bus' : 'Tambah Jadwal Keberangkatan' }}</h1>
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

    <form action="{{ $isEdit ? route('admin.schedules.update', $schedule) : route('admin.schedules.store') }}" method="POST">
        @csrf
        @if ($isEdit)
            @method('PUT')
        @endif

        <div class="form-group">
            <label for="vehicle_id">Bus *</label>
            <select name="vehicle_id" id="vehicle_id" required>
                <option value="">-- Pilih Bus --</option>
                @foreach ($buses as $bus)
                    <option value="{{ $bus->id }}" @selected(old('vehicle_id', $schedule->vehicle_id) == $bus->id)>
                        {{ $bus->name }} ({{ $bus->plate_number }})
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label for="route_id">Rute *</label>
            <select name="route_id" id="route_id" required>
                <option value="">-- Pilih Rute --</option>
                @foreach ($routes as $route)
                    <option value="{{ $route->id }}" @selected(old('route_id', $schedule->route_id) == $route->id)>
                        {{ $route->origin ?? '' }} - {{ $route->destination ?? '' }} (Rute #{{ $route->id }})
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label for="departure_at">Waktu Keberangkatan *</label>
            <input type="datetime-local" name="departure_at" id="departure_at" value="{{ old('departure_at', optional($schedule->departure_at)->format('Y-m-d\TH:i')) }}" required>
        </div>

        <div class="form-group">
            <label for="arrival_at">Waktu Kedatangan</label>
            <input type="datetime-local" name="arrival_at" id="arrival_at" value="{{ old('arrival_at', optional($schedule->arrival_at)->format('Y-m-d\TH:i')) }}">
        </div>

        <div class="form-group">
            <label for="price">Harga per Kursi (Rp) *</label>
            <input type="number" name="price" id="price" value="{{ old('price', $schedule->price ?? 0) }}" min="0" step="0.01" required>
        </div>

        <div class="form-group">
            <label for="status">Status Jadwal *</label>
            <select name="status" id="status" required>
                <option value="scheduled" @selected(old('status', $schedule->status ?? 'scheduled') === 'scheduled')>Terjadwal</option>
                <option value="departed" @selected(old('status', $schedule->status) === 'departed')>Berangkat</option>
                <option value="completed" @selected(old('status', $schedule->status) === 'completed')>Selesai</option>
                <option value="cancelled" @selected(old('status', $schedule->status) === 'cancelled')>Dibatalkan</option>
            </select>
        </div>

        <div class="actions">
            <button type="submit" class="btn btn-primary">Simpan Jadwal</button>
        </div>
    </form>

    @if ($isEdit && $schedule->vehicle)
        <hr style="margin: 24px 0; border: 0; border-top: 1px solid #e5e7eb;">
        <h3 style="margin: 0 0 10px;">Konfigurasi Kursi Bus ({{ $schedule->vehicle->name }})</h3>

        <form action="{{ route('admin.schedules.seats.store', $schedule) }}" method="POST" style="margin-bottom: 14px;">
            @csrf
            <div style="display: flex; gap: 10px; flex-wrap: wrap; align-items: end;">
                <div style="flex: 1; min-width: 150px;">
                    <label for="seat_number">Nomor Kursi *</label>
                    <input type="text" name="seat_number" id="seat_number" placeholder="Contoh: B01" required>
                </div>
                <div style="flex: 1; min-width: 150px;">
                    <label for="seat_type">Tipe Kursi</label>
                    <input type="text" name="seat_type" id="seat_type" placeholder="reguler / vip">
                </div>
                <div>
                    <button type="submit" class="btn btn-primary">Tambah Kursi</button>
                </div>
            </div>
        </form>

        @php
            $seatTypeLabels = [
                'regular' => 'Reguler',
                'reguler' => 'Reguler',
                'vip' => 'VIP',
            ];
        @endphp

        <table>
            <thead>
                <tr>
                    <th>Nomor Kursi</th>
                    <th>Tipe</th>
                    <th>Aktif</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($schedule->vehicle->seats as $seat)
                    @php
                        $seatTypeKey = strtolower((string) $seat->seat_type);
                        $seatTypeText = $seat->seat_type
                            ? ($seatTypeLabels[$seatTypeKey] ?? ucfirst((string) $seat->seat_type))
                            : '-';
                    @endphp
                    <tr>
                        <td>{{ $seat->seat_number }}</td>
                        <td>{{ $seatTypeText }}</td>
                        <td>{{ $seat->is_active ? 'Ya' : 'Tidak' }}</td>
                        <td>
                            <form action="{{ route('admin.schedules.seats.destroy', [$schedule, $seat]) }}" method="POST" onsubmit="return confirm('Hapus kursi ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4">Belum ada kursi pada bus ini.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    @endif
</div>
</body>
</html>

