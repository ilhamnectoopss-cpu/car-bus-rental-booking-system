<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pemesanan Kendaraan - Rent-in Car &amp; Bus</title>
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
        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 20px;
            border-bottom: 1px solid #e5e7eb;
            padding-bottom: 16px;
        }
        .top-bar h1 {
            margin: 0;
            font-size: 24px;
            color: #111827;
        }
        .top-bar p {
            margin: 4px 0 0;
            color: #4b5563;
            font-size: 14px;
        }
        .nav-actions {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
            align-items: center;
        }
        .grid-2 {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 16px;
        }
        .card {
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            padding: 14px;
            background: #ffffff;
        }
        .card img {
            width: 100%;
            height: 150px;
            object-fit: cover;
            border-radius: 6px;
            margin-bottom: 10px;
            background: #f3f4f6;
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
        .seats-box {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-top: 8px;
        }
        .seat-item {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 10px;
            border: 1px solid #94a3b8;
            border-radius: 5px;
            background: #ffffff;
            font-size: 13px;
            font-weight: normal;
        }
        .seat-item.booked {
            background: #fef2f2;
            border-color: #f87171;
            color: #991b1b;
        }
        .alert-error {
            background: #fef2f2;
            border: 1px solid #f87171;
            color: #991b1b;
            padding: 10px 12px;
            border-radius: 6px;
            margin-bottom: 16px;
            font-size: 13px;
        }
        .summary-box {
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            color: #1e3a8a;
            padding: 14px;
            border-radius: 6px;
            margin: 16px 0;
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
        .footer-nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 20px;
            padding-top: 16px;
            border-top: 1px solid #e5e7eb;
        }
        .right-actions {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
            align-items: center;
        }
        .hidden {
            display: none;
        }
    </style>
</head>
<body>
<div class="container">
    <div class="top-bar">
        <div>
            <h1>Pemesanan Mobil &amp; Bus</h1>
            <p>Pesan langsung tanpa registrasi atau login akun.</p>
        </div>
        <div class="nav-actions">
            <a href="{{ route('customer.home') }}" class="btn btn-light">&larr; Awal</a>
            <a href="{{ route('bookings.check.form') }}" class="btn btn-primary">Selanjutnya: Cek Status &amp; Bayar &rarr;</a>
        </div>
    </div>

    @if ($errors->any())
        <div class="alert-error">
            <strong>Periksa kembali input Anda:</strong>
            <ul style="margin:6px 0 0 18px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <h3 style="margin:0 0 10px;">Daftar Kendaraan Tersedia</h3>
    <div class="grid-2" style="margin-bottom: 24px;">
        @foreach ($cars as $car)
            <div class="card">
                @if ($car->photo_path)
                    <img src="{{ Storage::url($car->photo_path) }}" alt="{{ $car->name }}">
                @endif
                <strong>{{ $car->name }}</strong> (Mobil)
                <div>Kapasitas: {{ $car->capacity }} orang</div>
                <div>Tarif / Hari: Rp {{ number_format((float) $car->price_per_day, 0, ',', '.') }}</div>
                @if ($car->facilities)
                    <div>Fasilitas: {{ $car->facilities }}</div>
                @endif
            </div>
        @endforeach

        @foreach ($buses as $bus)
            <div class="card">
                @if ($bus->photo_path)
                    <img src="{{ Storage::url($bus->photo_path) }}" alt="{{ $bus->name }}">
                @endif
                <strong>{{ $bus->name }}</strong> (Bus)
                <div>Kapasitas: {{ $bus->capacity }} kursi</div>
                <div>Tarif Dasar / Hari: Rp {{ number_format((float) $bus->price_per_day, 0, ',', '.') }}</div>
                @if ($bus->facilities)
                    <div>Fasilitas: {{ $bus->facilities }}</div>
                @endif
            </div>
        @endforeach
    </div>

    <form action="{{ route('bookings.store') }}" method="POST" id="bookingForm">
        @csrf

        <div class="grid-2">
            <div class="form-group">
                <label for="service_type">Jenis Layanan *</label>
                <select name="service_type" id="service_type" required>
                    <option value="car" @selected(old('service_type', 'car') === 'car')>Rental Mobil (Harian)</option>
                    <option value="bus" @selected(old('service_type') === 'bus')>Tiket / Sewa Bus</option>
                </select>
            </div>

            <div class="form-group" id="carVehicleGroup">
                <label for="car_vehicle_id">Pilih Mobil *</label>
                <select id="car_vehicle_id" class="vehicle-selector" data-type="car">
                    <option value="">-- Pilih Mobil --</option>
                    @foreach ($cars as $car)
                        <option value="{{ $car->id }}" data-price="{{ (float) $car->price_per_day }}" @selected(old('vehicle_id') == $car->id && old('service_type', 'car') === 'car')>
                            {{ $car->name }} (Rp {{ number_format((float) $car->price_per_day, 0, ',', '.') }}/hari, Kap. {{ $car->capacity }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group hidden" id="busVehicleGroup">
                <label for="bus_vehicle_id">Pilih Bus *</label>
                <select id="bus_vehicle_id" class="vehicle-selector" data-type="bus">
                    <option value="">-- Pilih Bus --</option>
                    @foreach ($buses as $bus)
                        <option value="{{ $bus->id }}" @selected(old('vehicle_id') == $bus->id && old('service_type') === 'bus')>
                            {{ $bus->name }} (Kapasitas {{ $bus->capacity }} kursi)
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <input type="hidden" name="vehicle_id" id="vehicle_id" value="{{ old('vehicle_id') }}">

        <div id="busFields" class="hidden">
            <div class="form-group">
                <label for="schedule_id">Pilih Jadwal &amp; Rute Keberangkatan Bus *</label>
                <select name="schedule_id" id="schedule_id">
                    <option value="">-- Pilih Jadwal --</option>
                    @foreach ($schedules as $schedule)
                        @php
                            $routeLabel = $schedule->route
                                ? (($schedule->route->origin ?? '') . ' - ' . ($schedule->route->destination ?? ''))
                                : 'Rute #' . $schedule->route_id;
                        @endphp
                        <option
                            value="{{ $schedule->id }}"
                            data-vehicle-id="{{ $schedule->vehicle_id }}"
                            data-route-id="{{ $schedule->route_id }}"
                            data-price="{{ (float) $schedule->price }}"
                            @selected(old('schedule_id') == $schedule->id)
                        >
                            {{ optional($schedule->vehicle)->name ?? 'Bus' }} | {{ $routeLabel }} | Berangkat: {{ optional($schedule->departure_at)->format('d/m/Y H:i') }} | Rp {{ number_format((float) $schedule->price, 0, ',', '.') }}/kursi
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label>Ketersediaan &amp; Pemilihan Nomor Kursi Bus *</label>
                <p style="margin:0 0 6px; font-size:13px; color:#4b5563;">Kursi berwarna merah sudah dipesan pada jadwal yang dipilih.</p>
                <div id="seatsContainer" class="seats-box">
                    <span style="color:#6b7280; font-size:13px;">Pilih bus dan jadwal terlebih dahulu untuk melihat daftar kursi.</span>
                </div>
            </div>
        </div>

        <div class="grid-2">
            <div class="form-group">
                <label for="rental_start_date">Tanggal Mulai / Keberangkatan *</label>
                <input type="date" name="rental_start_date" id="rental_start_date" value="{{ old('rental_start_date', date('Y-m-d')) }}" min="{{ date('Y-m-d') }}" required>
            </div>

            <div class="form-group" id="endDateGroup">
                <label for="rental_end_date">Tanggal Selesai (Khusus Mobil)</label>
                <input type="date" name="rental_end_date" id="rental_end_date" value="{{ old('rental_end_date', date('Y-m-d')) }}" min="{{ date('Y-m-d') }}">
            </div>
        </div>

        <div class="grid-2">
            <div class="form-group">
                <label for="pickup_location">Lokasi Penjemputan</label>
                <input type="text" name="pickup_location" id="pickup_location" value="{{ old('pickup_location') }}" placeholder="Contoh: Terminal / Alamat Jemput">
            </div>

            <div class="form-group">
                <label for="dropoff_location">Lokasi Tujuan / Pengembalian</label>
                <input type="text" name="dropoff_location" id="dropoff_location" value="{{ old('dropoff_location') }}" placeholder="Contoh: Stasiun / Alamat Tujuan">
            </div>
        </div>

        <h3 style="margin:18px 0 10px;">Data Pelanggan / Penumpang</h3>
        <div class="grid-2">
            <div class="form-group">
                <label for="customer_name">Nama Lengkap *</label>
                <input type="text" name="customer_name" id="customer_name" value="{{ old('customer_name') }}" required>
            </div>

            <div class="form-group">
                <label for="id_card_number">Nomor KTP / Identitas *</label>
                <input type="text" name="id_card_number" id="id_card_number" value="{{ old('id_card_number') }}" required>
            </div>

            <div class="form-group">
                <label for="whatsapp_number">Nomor WhatsApp Aktif *</label>
                <input type="text" name="whatsapp_number" id="whatsapp_number" value="{{ old('whatsapp_number') }}" placeholder="Contoh: 081234567890" required>
            </div>

            <div class="form-group">
                <label for="email">Email (Opsional)</label>
                <input type="email" name="email" id="email" value="{{ old('email') }}">
            </div>
        </div>

        <div class="form-group">
            <label for="notes">Catatan Tambahan</label>
            <textarea name="notes" id="notes" rows="2">{{ old('notes') }}</textarea>
        </div>

        <div class="summary-box">
            <strong>Estimasi Rincian Biaya:</strong>
            <div id="costSummary" style="margin-top:4px;">Silakan lengkapi pilihan kendaraan, tanggal/jadwal, atau kursi.</div>
        </div>

        <div class="form-group">
            <label for="captcha_answer">Verifikasi Anti-Bot: {{ $captchaQuestion }} *</label>
            <input type="number" name="captcha_answer" id="captcha_answer" required style="max-width:220px;">
        </div>

        <div class="footer-nav">
            <a href="{{ route('customer.home') }}" class="btn btn-light">&larr; Kembali ke Awal</a>
            <div class="right-actions">
                <button type="submit" class="btn btn-primary">Checkout &amp; Buat Kode Booking</button>
                <a href="{{ route('bookings.check.form') }}" class="btn btn-light">Selanjutnya: Cek Status &rarr;</a>
            </div>
        </div>
    </form>
</div>

<script>
    const busSeatsData = @json(
        $buses->mapWithKeys(function ($bus) {
            return [
                $bus->id => $bus->seats->map(function ($seat) {
                    return [
                        'id' => $seat->id,
                        'seat_number' => $seat->seat_number,
                        'seat_type' => $seat->seat_type,
                    ];
                })->values(),
            ];
        })
    );

    const bookedSeatsBySchedule = @json($bookedSeatsBySchedule);
    const oldSelectedSeats = @json(old('seat_ids', [])).map(Number);

    const serviceTypeEl = document.getElementById('service_type');
    const carVehicleGroup = document.getElementById('carVehicleGroup');
    const busVehicleGroup = document.getElementById('busVehicleGroup');
    const carVehicleSelect = document.getElementById('car_vehicle_id');
    const busVehicleSelect = document.getElementById('bus_vehicle_id');
    const vehicleIdInput = document.getElementById('vehicle_id');
    const busFields = document.getElementById('busFields');
    const endDateGroup = document.getElementById('endDateGroup');
    const scheduleSelect = document.getElementById('schedule_id');
    const seatsContainer = document.getElementById('seatsContainer');
    const startDateInput = document.getElementById('rental_start_date');
    const endDateInput = document.getElementById('rental_end_date');
    const costSummary = document.getElementById('costSummary');

    function formatRupiah(num) {
        return 'Rp ' + Number(num || 0).toLocaleString('id-ID');
    }

    function filterSchedulesByBus(busId) {
        Array.from(scheduleSelect.options).forEach((opt, idx) => {
            if (idx === 0) return;
            const matches = String(opt.dataset.vehicleId) === String(busId);
            opt.hidden = !matches;
            if (!matches && opt.selected) {
                opt.selected = false;
            }
        });
    }

    function renderSeats() {
        const type = serviceTypeEl.value;
        if (type !== 'bus') return;

        const busId = busVehicleSelect.value;
        const scheduleId = scheduleSelect.value;

        if (!busId || !scheduleId) {
            seatsContainer.innerHTML = '<span style="color:#6b7280; font-size:13px;">Pilih bus dan jadwal terlebih dahulu untuk melihat daftar kursi.</span>';
            updateCostSummary();
            return;
        }

        const seats = busSeatsData[busId] || [];
        const bookedIds = (bookedSeatsBySchedule[scheduleId] || []).map(Number);

        if (seats.length === 0) {
            seatsContainer.innerHTML = '<span style="color:#6b7280; font-size:13px;">Belum ada kursi aktif pada bus ini.</span>';
            updateCostSummary();
            return;
        }

        seatsContainer.innerHTML = '';
        seats.forEach((seat) => {
            const isBooked = bookedIds.includes(Number(seat.id));
            const isChecked = !isBooked && oldSelectedSeats.includes(Number(seat.id));

            const label = document.createElement('label');
            label.className = 'seat-item' + (isBooked ? ' booked' : '');

            const checkbox = document.createElement('input');
            checkbox.type = 'checkbox';
            checkbox.name = 'seat_ids[]';
            checkbox.value = seat.id;
            checkbox.disabled = isBooked;
            checkbox.checked = isChecked;
            checkbox.style.width = 'auto';
            checkbox.addEventListener('change', updateCostSummary);

            const text = document.createElement('span');
            text.textContent = seat.seat_number + (seat.seat_type ? ` (${seat.seat_type})` : '') + (isBooked ? ' - Terpesan' : '');

            label.appendChild(checkbox);
            label.appendChild(text);
            seatsContainer.appendChild(label);
        });

        updateCostSummary();
    }

    function updateCostSummary() {
        const type = serviceTypeEl.value;

        if (type === 'car') {
            const selectedOpt = carVehicleSelect.options[carVehicleSelect.selectedIndex];
            const pricePerDay = selectedOpt ? parseFloat(selectedOpt.dataset.price || 0) : 0;

            if (!carVehicleSelect.value || !startDateInput.value) {
                costSummary.textContent = 'Pilih mobil dan tanggal penyewaan untuk melihat estimasi biaya.';
                return;
            }

            const start = new Date(startDateInput.value + 'T00:00:00');
            const end = new Date((endDateInput.value || startDateInput.value) + 'T00:00:00');
            const diffDays = Math.max(1, Math.round((end - start) / (1000 * 60 * 60 * 24)) + 1);
            const total = pricePerDay * diffDays;

            costSummary.textContent = `${diffDays} hari × ${formatRupiah(pricePerDay)} = ${formatRupiah(total)}`;
        } else {
            const selectedSched = scheduleSelect.options[scheduleSelect.selectedIndex];
            const seatPrice = selectedSched && selectedSched.value ? parseFloat(selectedSched.dataset.price || 0) : 0;
            const checkedSeats = seatsContainer.querySelectorAll('input[name="seat_ids[]"]:checked').length;
            const total = seatPrice * checkedSeats;

            costSummary.textContent = `${checkedSeats} kursi × ${formatRupiah(seatPrice)} = ${formatRupiah(total)}`;
        }
    }

    function syncServiceMode() {
        const type = serviceTypeEl.value;
        if (type === 'bus') {
            carVehicleGroup.classList.add('hidden');
            busVehicleGroup.classList.remove('hidden');
            busFields.classList.remove('hidden');
            endDateGroup.classList.add('hidden');
            vehicleIdInput.value = busVehicleSelect.value || '';
            filterSchedulesByBus(busVehicleSelect.value);
            renderSeats();
        } else {
            carVehicleGroup.classList.remove('hidden');
            busVehicleGroup.classList.add('hidden');
            busFields.classList.add('hidden');
            endDateGroup.classList.remove('hidden');
            vehicleIdInput.value = carVehicleSelect.value || '';
            updateCostSummary();
        }
    }

    serviceTypeEl.addEventListener('change', syncServiceMode);

    carVehicleSelect.addEventListener('change', function () {
        vehicleIdInput.value = this.value;
        updateCostSummary();
    });

    busVehicleSelect.addEventListener('change', function () {
        vehicleIdInput.value = this.value;
        filterSchedulesByBus(this.value);
        renderSeats();
    });

    scheduleSelect.addEventListener('change', renderSeats);
    startDateInput.addEventListener('change', function () {
        if (endDateInput.value && endDateInput.value < this.value) {
            endDateInput.value = this.value;
        }
        endDateInput.min = this.value;
        updateCostSummary();
    });
    endDateInput.addEventListener('change', updateCostSummary);

    syncServiceMode();
</script>
</body>
</html>
