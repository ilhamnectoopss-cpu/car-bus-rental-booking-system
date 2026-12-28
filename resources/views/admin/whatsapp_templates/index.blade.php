<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Template WhatsApp - Admin Rent-in</title>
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
        .alert-success {
            background: #ecfdf5;
            border: 1px solid #34d399;
            color: #065f46;
            padding: 10px 12px;
            border-radius: 6px;
            margin-bottom: 14px;
            font-size: 13px;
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
        .message-preview {
            white-space: pre-line;
            max-width: 380px;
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
        <a href="{{ route('admin.schedules.index') }}">Jadwal &amp; Kursi</a>
        <a href="{{ route('admin.reports.index') }}">Laporan</a>
        <a href="{{ route('admin.whatsapp-templates.index') }}" class="active">Template WA</a>
    </div>

    <div class="top-bar">
        <h1>Template Pesan WhatsApp</h1>
        <a href="{{ route('admin.whatsapp-templates.create') }}" class="btn btn-md btn-primary">+ Tambah Template</a>
    </div>

    @if (session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    <table>
        <thead>
            <tr>
                <th>Nama Template</th>
                <th>Event Key</th>
                <th>Isi Pesan</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
