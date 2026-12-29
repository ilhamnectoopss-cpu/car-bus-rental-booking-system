<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $isEdit ? 'Edit Rute' : 'Tambah Rute' }} - Admin</title>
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
        input[type="text"],
        input[type="number"] {
            width: 100%;
            padding: 8px 10px;
            border: 1px solid #cbd5e1;
            border-radius: 4px;
            font-size: 13px;
        }
        .checkbox-inline {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-weight: normal;
            cursor: pointer;
        }
        .checkbox-inline input[type="checkbox"] {
            width: auto;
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
        .btn-primary {
            background: #2563eb;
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
        <h1>{{ $isEdit ? 'Edit Rute Perjalanan' : 'Tambah Rute Perjalanan' }}</h1>
    </div>

    @if ($errors->any())
        <div class="alert-error">
            <ul style="margin: 0 0 0 18px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ $isEdit ? route('admin.routes.update', $route) : route('admin.routes.store') }}" method="POST">
        @csrf
        @if ($isEdit)
            @method('PUT')
        @endif

        <div class="form-group">
            <label for="origin">Kota / Lokasi Asal *</label>
            <input type="text" name="origin" id="origin" value="{{ old('origin', $route->origin) }}" required>
        </div>

        <div class="form-group">
            <label for="destination">Kota / Lokasi Tujuan *</label>
            <input type="text" name="destination" id="destination" value="{{ old('destination', $route->destination) }}" required>
        </div>

        <div class="form-group">
            <label for="pickup_location">Titik Penjemputan</label>
            <input type="text" name="pickup_location" id="pickup_location" value="{{ old('pickup_location', $route->pickup_location) }}">
        </div>

        <div class="form-group">
            <label for="dropoff_location">Titik Pengantaran / Turun</label>
            <input type="text" name="dropoff_location" id="dropoff_location" value="{{ old('dropoff_location', $route->dropoff_location) }}">
        </div>

        <div class="form-group">
            <label for="distance_km">Jarak Tempuh (km)</label>
            <input type="number" name="distance_km" id="distance_km" value="{{ old('distance_km', $route->distance_km) }}" min="0" step="0.1">
        </div>

        <div class="form-group">
            <label for="estimated_minutes">Estimasi Waktu Tempuh (menit)</label>
            <input type="number" name="estimated_minutes" id="estimated_minutes" value="{{ old('estimated_minutes', $route->estimated_minutes) }}" min="1">
        </div>

        <div class="form-group">
            <label for="ticket_price">Harga Tiket Dasar (Rp) *</label>
            <input type="number" name="ticket_price" id="ticket_price" value="{{ old('ticket_price', $route->ticket_price ?? 0) }}" min="0" step="0.01" required>
        </div>

        <div class="form-group">
            <label class="checkbox-inline" for="is_active">
                <input type="checkbox" name="is_active" id="is_active" value="1" @checked(old('is_active', $route->is_active ?? true))>
                <span>Rute Aktif</span>
            </label>
        </div>

        <div class="actions">
            <a href="{{ route('admin.routes.index') }}" class="btn btn-light">&larr; Kembali ke Daftar Rute</a>
            <button type="submit" class="btn btn-primary">Simpan Rute</button>
        </div>
    </form>
</div>
</body>
</html>