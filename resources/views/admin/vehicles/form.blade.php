<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $isEdit ? 'Edit Kendaraan' : 'Tambah Kendaraan' }} - Admin</title>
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
        input, select, textarea {
            width: 100%;
            padding: 8px 10px;
            border: 1px solid #cbd5e1;
            border-radius: 4px;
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
        .btn-primary {
            background: #2563eb;
            color: #ffffff;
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
        <a href="{{ route('admin.vehicles.index') }}" class="active">Kendaraan</a>
        <a href="{{ route('admin.schedules.index') }}">Jadwal &amp; Kursi</a>
        <a href="{{ route('admin.reports.index') }}">Laporan</a>
        <a href="{{ route('admin.whatsapp-templates.index') }}">Template WA</a>
    </div>

    <div class="page-header">
        <h1>{{ $isEdit ? 'Edit Kendaraan' : 'Tambah Kendaraan' }}</h1>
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

    <form
        action="{{ $isEdit ? route('admin.vehicles.update', $vehicle) : route('admin.vehicles.store') }}"
        method="POST"
        enctype="multipart/form-data"
    >
        @csrf
        @if ($isEdit)
            @method('PUT')
        @endif

        <div class="form-group">
            <label for="category_id">Kategori Layanan</label>
            <select name="category_id" id="category_id">
                <option value="">-- Tanpa Kategori --</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected(old('category_id', $vehicle->category_id) == $category->id)>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label for="type">Tipe Kendaraan *</label>
            <select name="type" id="type" required>
                <option value="car" @selected(old('type', $vehicle->type) === 'car')>Mobil</option>
                <option value="bus" @selected(old('type', $vehicle->type) === 'bus')>Bus</option>
            </select>
        </div>

        <div class="form-group">
            <label for="name">Nama Kendaraan *</label>
            <input type="text" name="name" id="name" value="{{ old('name', $vehicle->name) }}" required>
        </div>

        <div class="form-group">
            <label for="plate_number">Nomor Polisi *</label>
            <input type="text" name="plate_number" id="plate_number" value="{{ old('plate_number', $vehicle->plate_number) }}" required>
        </div>

        <div class="form-group">
            <label for="capacity">Kapasitas Penumpang *</label>
            <input type="number" name="capacity" id="capacity" value="{{ old('capacity', $vehicle->capacity ?? 1) }}" min="1" required>
        </div>

        <div class="form-group">
            <label for="price_per_day">Tarif per Hari (Rp) *</label>
            <input type="number" name="price_per_day" id="price_per_day" value="{{ old('price_per_day', $vehicle->price_per_day ?? 0) }}" min="0" step="0.01" required>
        </div>

        <div class="form-group">
            <label for="status">Status Kendaraan *</label>
            <select name="status" id="status" required>
                <option value="available" @selected(old('status', $vehicle->status ?? 'available') === 'available')>Tersedia</option>
                <option value="rented" @selected(old('status', $vehicle->status) === 'rented')>Disewa</option>
                <option value="maintenance" @selected(old('status', $vehicle->status) === 'maintenance')>Perawatan</option>
                <option value="unavailable" @selected(old('status', $vehicle->status) === 'unavailable')>Tidak Tersedia</option>
            </select>
        </div>

        <div class="form-group">
            <label for="description">Deskripsi</label>
            <textarea name="description" id="description" rows="4">{{ old('description', $vehicle->description) }}</textarea>
        </div>

        <div class="form-group">
            <label for="photo">Foto Kendaraan</label>
            <input type="file" name="photo" id="photo" accept="image/*">
        </div>

        <div class="actions">
            <button type="submit" class="btn btn-primary">Simpan Kendaraan</button>
        </div>
    </form>
</div>
</body>
</html>


