
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Operasional Admin | Rent-in</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f4f5f7;
            color: #222;
            margin: 0;
            padding: 25px;
        }

        .container {
            max-width: 1200px;
            margin: auto;
        }

        .header, .section {
            background: white;
            padding: 24px;
            border-radius: 10px;
            margin-bottom: 25px;
        }

        .header a {
            color: #333;
            text-decoration: none;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 750px;
        }

        th, td {
            padding: 13px;
            border-bottom: 1px solid #eee;
            text-align: left;
            font-size: 14px;
        }

        th {
            background: #f8f8f8;
        }

        button, select {
            padding: 9px 12px;
            border-radius: 5px;
            border: 1px solid #ddd;
        }

        button {
            background: #222;
            color: white;
            cursor: pointer;
        }

        button:hover {
            opacity: 0.85;
        }

        .success {
            background: #e7f7ed;
            color: #176b36;
            padding: 12px;
            margin-bottom: 20px;
            border-radius: 6px;
        }

        .error {
            color: #c62828;
            font-size: 13px;
        }

        form {
            margin: 0;
        }

        .action-form {
            display: flex;
            gap: 7px;
            align-items: center;
        }

        .pagination {
            margin-top: 15px;
        }

        /* Tampilan pesan WhatsApp */
        .whatsapp-box {
            background: #f0faf3;
            border: 1px solid #b8e2c4;
            padding: 18px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .whatsapp-box h3 {
            margin-top: 0;
            color: #176b36;
        }

        .whatsapp-message {
            background: white;
            padding: 15px;
            border-radius: 6px;
            line-height: 1.6;
            white-space: pre-line;
            overflow-wrap: anywhere;
        }

        .copy-button {
            margin-top: 12px;
            background: #176b36;
        }

        @media (max-width: 600px) {
            body {
                padding: 12px;
            }

            .section, .header {
                padding: 15px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    {{-- HEADER --}}
    <div class="header">
        <h1>Operasional Admin Rent-in</h1>

        <a href="{{ route('admin.dashboard') }}">
            &larr; Kembali ke Dashboard
        </a>
    </div>

    {{-- PESAN SUKSES --}}
    @if (session('success'))
        <div class="success">
            {{ session('success') }}
        </div>
    @endif

    {{-- PESAN ERROR --}}
    @if ($errors->any())
        <div class="error">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    {{-- PESAN WHATSAPP --}}
    @if (session('whatsapp_message'))
        <div class="whatsapp-box">

            <h3>Pesan WhatsApp Konfirmasi</h3>

            <p>
                Pesan berikut dibuat berdasarkan template
                WhatsApp yang tersimpan di database.
            </p>

            <div
                class="whatsapp-message"
                id="whatsappMessage"
            >{{ session('whatsapp_message') }}</div>

            <button
                type="button"
                class="copy-button"
                onclick="copyWhatsAppMessage()"
            >
                Salin Pesan WhatsApp
            </button>

        </div>
    @endif

    {{-- VERIFIKASI PEMBAYARAN --}}
    <div class="section">

        <h2>Verifikasi Pembayaran</h2>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Kode Booking</th>
                        <th>Pelanggan</th>
                        <th>Jumlah</th>
                        <th>Metode</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($payments as $payment)
                        <tr>

                            <td>
                                {{ $payment->booking->booking_code ?? '-' }}
                            </td>

                            <td>
                                {{ $payment->booking->customer_name ?? '-' }}
                            </td>

                            <td>
                                Rp {{ number_format((float) $payment->amount, 0, ',', '.') }}
                            </td>

                            <td>
                                {{ $payment->payment_method }}
                            </td>

                            <td>
                                {{ $payment->status }}
                            </td>

                            <td>
                                @if ($payment->status === 'pending')
                                    <form
                                        class="action-form"
                                        action="{{ route('admin.payments.update-status', $payment) }}"
                                        method="POST"
                                    >
                                        @csrf
                                        @method('PATCH')

                                        <button
                                            type="submit"
                                            name="status"
                                            value="verified"
                                        >
                                            Verifikasi
                                        </button>

                                        <button
                                            type="submit"
                                            name="status"
                                            value="rejected"
                                        >
                                            Tolak
                                        </button>
                                    </form>
                                @else
                                    Sudah diproses
                                @endif
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="6">
                                Belum ada pembayaran.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination">
            {{ $payments->links() }}
        </div>

    </div>

    {{-- PENGELOLAAN STATUS PERJALANAN --}}
    <div class="section">

        <h2>Pengelolaan Status Perjalanan</h2>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Kode Booking</th>
                        <th>Pelanggan</th>
                        <th>Kendaraan</th>
                        <th>Status Booking</th>
                        <th>Status Perjalanan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($bookings as $booking)
                        <tr>

                            <td>
                                {{ $booking->booking_code }}
                            </td>

                            <td>
                                {{ $booking->customer_name }}
                            </td>

                            <td>
                                {{ $booking->vehicle->name ?? '-' }}
                            </td>

                            <td>
                                {{ $booking->booking_status }}
                            </td>

                            <td>
                                {{ $booking->trip_status }}
                            </td>

                            <td>
                                @if ($booking->booking_status === 'confirmed')

                                    <form
                                        class="action-form"
                                        action="{{ route('admin.bookings.update-trip-status', $booking) }}"
                                        method="POST"
                                    >
                                        @csrf
                                        @method('PATCH')

                                        <select name="trip_status" required>

                                            <option
                                                value="not_started"
                                                @selected($booking->trip_status === 'not_started')
                                            >
                                                Belum Dimulai
                                            </option>

                                            <option
                                                value="ongoing"
                                                @selected($booking->trip_status === 'ongoing')
                                            >
                                                Sedang Berlangsung
                                            </option>

                                            <option
                                                value="completed"
                                                @selected($booking->trip_status === 'completed')
                                            >
                                                Selesai
                                            </option>

                                            <option
                                                value="cancelled"
                                                @selected($booking->trip_status === 'cancelled')
                                            >
                                                Dibatalkan
                                            </option>

                                        </select>

                                        <button type="submit">
                                            Simpan
                                        </button>

                                    </form>

                                @else
                                    Menunggu konfirmasi booking
                                @endif
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="6">
                                Belum ada pemesanan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination">
            {{ $bookings->links() }}
        </div>

    </div>

</div>

{{-- JAVASCRIPT SALIN PESAN --}}
<script>
    function copyWhatsAppMessage() {
        const message = document
            .getElementById('whatsappMessage')
            .innerText;

        navigator.clipboard.writeText(message)
            .then(() => {
                alert('Pesan WhatsApp berhasil disalin!');
            })
            .catch(() => {
                alert('Gagal menyalin pesan. Silakan salin secara manual.');
            });
    }
</script>

</body>
</html>
