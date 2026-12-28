<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $isEdit ? 'Edit Template WhatsApp' : 'Tambah Template WhatsApp' }} - Admin Rent-in</title>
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
        .field {
            margin-bottom: 14px;
        }
        label {
            display: block;
            font-weight: bold;
            margin-bottom: 6px;
            font-size: 13px;
        }
        input, textarea {
            width: 100%;
            padding: 8px 10px;
            border: 1px solid #cbd5e1;
            border-radius: 4px;
            font-size: 13px;
        }
        .error {
            color: #dc2626;
            font-size: 12px;
            margin-top: 4px;
        }
        .hint {
            font-size: 12px;
            color: #4b5563;
            margin-top: 4px;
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
        <a href="{{ route('admin.vehicles.index') }}">Kendaraan</a>
        <a href="{{ route('admin.schedules.index') }}">Jadwal &amp; Kursi</a>
        <a href="{{ route('admin.reports.index') }}">Laporan</a>
        <a href="{{ route('admin.whatsapp-templates.index') }}" class="active">Template WA</a>
    </div>

    <div class="page-header">
        <h1>{{ $isEdit ? 'Edit Template WhatsApp' : 'Tambah Template WhatsApp' }}</h1>
    </div>

    <form action="{{ $isEdit ? route('admin.whatsapp-templates.update', $template) : route('admin.whatsapp-templates.store') }}" method="POST">
        @csrf
        @if ($isEdit)
            @method('PUT')
        @endif

        <div class="field">
            <label for="name">Nama Template *</label>
            <input type="text" id="name" name="name" value="{{ old('name', $template->name) }}" required>
            @error('name') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div class="field">
            <label for="event_key">Event Key *</label>
            <input type="text" id="event_key" name="event_key" value="{{ old('event_key', $template->event_key) }}" placeholder="contoh: booking_confirmed" required>
            @error('event_key') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div class="field">
            <label for="message_body">Isi Pesan *</label>
            <textarea id="message_body" name="message_body" rows="5" required>{{ old('message_body', $template->message_body) }}</textarea>
            <div class="hint">Placeholder yang didukung: {customer_name}, {booking_code}, {total_amount}</div>
            @error('message_body') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div class="field">
            <label style="font-weight: normal;">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $template->is_active ?? true) ? 'checked' : '' }} style="width: auto; margin-right: 6px;">
                Aktifkan template ini
            </label>
        </div>

        <div class="actions">
            <button type="submit" class="btn btn-primary">Simpan Template</button>
        </div>
    </form>
</div>
</body>
</html>
