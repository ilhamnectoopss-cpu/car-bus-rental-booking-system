<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pemesanan Kendaraan (Mobil &amp; Bus) - Rent-in</title>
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
            padding-bottom: 16px;
            margin-bottom: 20px;
            border-bottom: 1px solid #e5e7eb;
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
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 16px;
        }
        .catalog-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 14px;
            margin-top: 10px;
        }
        .vehicle-card {
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            padding: 12px;
            background: #f9fafb;
        }
        .vehicle-card img {
            width: 100%;
            height: 140px;
            object-fit: cover;
            border-radius: 6px;
            margin-bottom: 10px;
            background: #e5e7eb;
        }
        .vehicle-card h4 {
            margin: 0 0 4px;
            font-size: 15px;
            color: #111827;
        }
        .vehicle-meta {
            font-size: 12px;
            color: #4b5563;
            margin-bottom: 6px;
        }
        .box {
            border: 1px solid #e5e7eb;
            background: #ffffff;
            padding: 18px;
            border-radius: 8px;
            margin-top: 18px;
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
        .seat-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-top: 8px;
        }
        .seat-item {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 7px 11px;
            border: 1px solid #cbd5e1;
            border-radius: 5px;
            background: #ffffff;
            font-size: 13px;
            font-weight: normal;
            cursor: pointer;
        }
        .seat-item input[type="checkbox"] {
            width: auto;
            margin: 0;
        }
        .seat-item.booked {
            background: #fee2e2;
            border-color: #fca5a5;
            color: #991b1b;
            cursor: not-allowed;
            opacity: 0.75;
        }
        .summary-box {
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            color: #1e3a8a;
            padding: 14px;
            border-radius: 6px;
            margin-top: 14px;
            font-size: 13px;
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
        .hidden-section {
            display: none;
        }
    </style>
</head>
<body>
<div class="container">
    <div class="top-bar">
        <div>
            <h1>Pemesanan Rental Mobil &amp; Tiket Bus</h1>
            <p>Pesan langsung tanpa registrasi atau login akun. Simpan kode booking untuk cek status dan pembayaran.</p>
        </div>
        <div class="nav-actions">
            <a href="{{ route('bookings.check.form') }}" class="btn btn-light">Cek Pemesanan &amp; Bayar</a>
            <a href="{{ route('admin.login') }}" class="btn btn-primary">Portal Admin</a>
        </div>
    </div>

    @if ($errors->any())
        <div class="alert-error">
            <strong>Periksa kembali isian formulir Anda:</strong>
            <ul style="margin: 6px 0 0 18px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="box">
        <h3 style="margin-top: 0;">Armada Tersedia</h3>
        <div class="grid-2">
            <div>
                <h4 style="margin: 0 0 6px;">Mobil (Sewa Harian)</h4>
                @if ($cars->isEmpty())
                    <p style="color: #4b5563; margin: 0;">Belum ada mobil tersedia saat ini.</p>
                @else
                    <div class="catalog-grid">
                        @foreach ($cars as $car)
                            <div class="vehicle-card">
                                @if (!empty($car->photo))
                                    <img src="{{ asset('storage/' . ltrim($car->photo, '/')) }}" alt="{{ $car->name }}">
                                @endif
                                <h4>{{ $car->name }}</h4>
                                <div class="vehicle-meta">
                                    Kapasitas: {{ $car->capacity }} orang &bull; Plat: {{ $car->plate_number }}<br>
                                    <strong>Rp {{ number_format((float) $car->price_per_day, 0, ',', '.') }} / hari</strong>
                                </div>
                                @if (!empty($car->description))
                                    <div style="font-size: 12px; color: #374151;">{{ $car->description }}</div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <div>
                <h4 style="margin: 0 0 6px;">Bus (Tiket per Kursi &amp; Jadwal)</h4>
                @if ($buses->isEmpty())
                    <p style="color: #4b5563; margin: 0;">Belum ada bus tersedia saat ini.</p>
                @else
                    <div class="catalog-grid">
                        @foreach ($buses as $bus)
                            <div class="vehicle-card">
                                @if (!empty($bus->photo))
                                    <img src="{{ asset('storage/' . ltrim($bus->photo, '/')) }}" alt="{{ $bus->name }}">
                                @endif
                                <h4>{{ $bus->name }}</h4>
                                <div class="vehicle-meta">
                                    Kapasitas: {{ $bus->capacity }} kursi &bull; Plat: {{ $bus->plate_number }}<br>
                                    Kursi aktif: {{ $bus->seats->count() }} kursi
                                </div>
                                @if (!empty($bus->description))
                                    <div style="font-size: 12px; color: #374151;">{{ $bus->description }}</div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>

    @php
        $selectedService = old('service_type', 'car');
        $oldVehicleId = (int) old('vehicle_id', 0);
        $oldScheduleId = (int) old('schedule_id', 0);

        $oldSeatIds = [];
        foreach ((array) old('seat_ids', []) as $seatId) {
            $oldSeatIds[] = (int) $seatId;
        }

        $busesPayload = [];
        foreach ($buses as $bus) {
            $seatsList = [];
            foreach ($bus->seats as $seat) {
                $seatsList[] = [
                    'id' => $seat->id,
                    'seat_number' => $seat->seat_number,
                    'seat_type' => $seat->seat_type,
                ];
            }
            $busesPayload[] = [
                'id' => $bus->id,
                'seats' => $seatsList,
            ];
        }
    @endphp

    <form action="{{ route('bookings.store') }}" method="POST" id="bookingForm" class="box">
        @csrf
        <h3 style="margin-top: 0;">Formulir Pemesanan</h3>

        <div class="grid-2">
            <div class="form-group">
                <label for="service_type">Jenis Layanan *</label>
                <select name="service_type" id="service_type" required>
                    <option value="car" @selected($selectedService === 'car')>Rental Mobil (Harian)</option>
                    <option value="bus" @selected($selectedService === 'bus')>Tiket Bus (Pilih Kursi &amp; Jadwal)</option>
                </select>
            </div>

            <div class="form-group" id="carSelectWrapper">
                <label for="car_vehicle_id">Pilih Mobil *</label>
                <select id="car_vehicle_id" class="vehicle-selector" data-service="car">
                    <option value="">-- Pilih Mobil --</option>
                    @foreach ($cars as $car)
                        @php
                            $isSelectedCar = $selectedService === 'car' && $oldVehicleId === (int) $car->id;
                        @endphp
                        <option
                            value="{{ $car->id }}"
                            data-price="{{ (float) $car->price_per_day }}"
                            @selected($isSelectedCar)
                        >
                            {{ $car->name }} - Rp {{ number_format((float) $car->price_per_day, 0, ',', '.') }}/hari ({{ $car->capacity }} kursi)
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group hidden-section" id="busSelectWrapper">
                <label for="bus_vehicle_id">Pilih Bus *</label>
                <select id="bus_vehicle_id" class="vehicle-selector" data-service="bus">
                    <option value="">-- Pilih Bus --</option>
                    @foreach ($buses as $bus)
                        @php
                            $isSelectedBus = $selectedService === 'bus' && $oldVehicleId === (int) $bus->id;
                        @endphp
                        <option
                            value="{{ $bus->id }}"
                            @selected($isSelectedBus)
                        >
                            {{ $bus->name }} ({{ $bus->plate_number }}) - Kapasitas {{ $bus->capacity }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <input type="hidden" name="vehicle_id" id="vehicle_id" value="{{ old('vehicle_id') }}">

        <div id="busSection" class="hidden-section">
            <div class="form-group">
                <label for="schedule_id">Jadwal Keberangkatan Bus *</label>
                <select name="schedule_id" id="schedule_id">
                    <option value="">-- Pilih Jadwal --</option>
                    @foreach ($schedules as $schedule)
                        @php
                            $origin = $schedule->route->origin ?? '-';
                            $destination = $schedule->route->destination ?? '-';
                            $depDate = optional($schedule->departure_at)->format('Y-m-d');
                            $depLabel = optional($schedule->departure_at)->format('d-m-Y H:i');
                            $isSelectedSchedule = $oldScheduleId === (int) $schedule->id;
                        @endphp
                        <option
                            value="{{ $schedule->id }}"
                            data-vehicle-id="{{ $schedule->vehicle_id }}"
                            data-price="{{ (float) $schedule->price }}"
                            data-departure-date="{{ $depDate }}"
                            @selected($isSelectedSchedule)
                        >
                            {{ $origin }} - {{ $destination }} | {{ $schedule->vehicle->name ?? 'Bus' }} | {{ $depLabel }} | Rp {{ number_format((float) $schedule->price, 0, ',', '.') }}/kursi
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label>Ketersediaan &amp; Nomor Kursi Bus *</label>
                <div id="seatContainer" class="seat-grid">
                    <span style="color: #6b7280; font-size: 13px;">Pilih bus dan jadwal terlebih dahulu untuk melihat daftar kursi.</span>
                </div>
            </div>
        </div>

        <div class="grid-2">
            <div class="form-group">
                <label for="rental_start_date">Tanggal Mulai / Keberangkatan *</label>
                <input
                    type="date"
                    name="rental_start_date"
                    id="rental_start_date"
                    value="{{ old('rental_start_date', now()->toDateString()) }}"
                    min="{{ now()->toDateString() }}"
                    required
                >
            </div>

            <div class="form-group" id="endDateWrapper">
                <label for="rental_end_date">Tanggal Selesai Sewa</label>
                <input
                    type="date"
                    name="rental_end_date"
                    id="rental_end_date"
                    value="{{ old('rental_end_date', now()->toDateString()) }}"
                    min="{{ now()->toDateString() }}"
                >
            </div>
        </div>

        <div class="grid-2">
            <div class="form-group">
                <label for="customer_name">Nama Lengkap *</label>
                <input type="text" name="customer_name" id="customer_name" value="{{ old('customer_name') }}" required>
            </div>

            <div class="form-group">
                <label for="id_card_number">Nomor KTP / Identitas *</label>
                <input type="text" name="id_card_number" id="id_card_number" value="{{ old('id_card_number') }}" required>
            </div>
        </div>

        <div class="grid-2">
            <div class="form-group">
                <label for="whatsapp_number">Nomor WhatsApp Aktif *</label>
                <input type="text" name="whatsapp_number" id="whatsapp_number" value="{{ old('whatsapp_number') }}" placeholder="Contoh: 081234567890" required>
            </div>

            <div class="form-group">
                <label for="email">Email (Opsional)</label>
                <input type="email" name="email" id="email" value="{{ old('email') }}">
            </div>
        </div>

        <div class="grid-2">
            <div class="form-group">
                <label for="pickup_location">Lokasi Penjemputan</label>
                <input type="text" name="pickup_location" id="pickup_location" value="{{ old('pickup_location') }}">
            </div>

            <div class="form-group">
                <label for="dropoff_location">Lokasi Tujuan / Pengembalian</label>
                <input type="text" name="dropoff_location" id="dropoff_location" value="{{ old('dropoff_location') }}">
            </div>
        </div>

        <div class="form-group" id="passengersWrapper">
            <label for="total_passengers">Jumlah Penumpang</label>
            <input type="number" name="total_passengers" id="total_passengers" value="{{ old('total_passengers', 1) }}" min="1">
        </div>

        <div class="form-group">
            <label for="notes">Catatan Tambahan</label>
            <textarea name="notes" id="notes" rows="3">{{ old('notes') }}</textarea>
        </div>

        <div class="form-group">
            <label for="captcha_answer">Verifikasi Keamanan: {{ $captchaQuestion }} *</label>
            <input type="text" name="captcha_answer" id="captcha_answer" required autocomplete="off">
        </div>

        <div class="summary-box">
            <strong>Estimasi Total Pembayaran:</strong>
            <div id="estimatedTotalText" style="font-size: 16px; font-weight: bold; margin-top: 4px;">Rp 0</div>
        </div>

        <div style="margin-top: 18px;">
            <button type="submit" class="btn btn-primary">Buat Pemesanan</button>
        </div>
    </form>
</div>

<script>
    const busesData = @json($busesPayload);
    const bookedSeatsBySchedule = @json($bookedSeatsBySchedule);
    const oldSeatIds = @json($oldSeatIds);

    const serviceSelect = document.getElementById('service_type');
    const carWrapper = document.getElementById('carSelectWrapper');
    const busWrapper = document.getElementById('busSelectWrapper');
    const carSelect = document.getElementById('car_vehicle_id');
    const busSelect = document.getElementById('bus_vehicle_id');
    const vehicleIdInput = document.getElementById('vehicle_id');
    const busSection = document.getElementById('busSection');
    const scheduleSelect = document.getElementById('schedule_id');
    const seatContainer = document.getElementById('seatContainer');
    const startDateInput = document.getElementById('rental_start_date');
    const endDateInput = document.getElementById('rental_end_date');
    const endDateWrapper = document.getElementById('endDateWrapper');
    const passengersInput = document.getElementById('total_passengers');
    const passengersWrapper = document.getElementById('passengersWrapper');
    const totalText = document.getElementById('estimatedTotalText');

    function formatRupiah(num) {
        return 'Rp ' + Math.round(Number(num) || 0).toLocaleString('id-ID');
    }

    function filterSchedulesByBus() {
        const selectedBusId = busSelect.value;
        let hasSelectedStillVisible = false;

        Array.from(scheduleSelect.options).forEach((opt) => {
            if (!opt.value) return;
            const matches = !selectedBusId || opt.dataset.vehicleId === selectedBusId;
            opt.hidden = !matches;
            if (!matches && opt.selected) {
                opt.selected = false;
            }
            if (matches && opt.selected) {
                hasSelectedStillVisible = true;
            }
        });

        if (!hasSelectedStillVisible && scheduleSelect.value) {
            const currentOpt = scheduleSelect.selectedOptions[0];
            if (currentOpt && currentOpt.hidden) {
                scheduleSelect.value = '';
            }
        }
    }

    function renderSeats() {
        const service = serviceSelect.value;
        if (service !== 'bus') return;

        const busId = parseInt(busSelect.value, 10);
        const scheduleId = scheduleSelect.value;
        const busObj = busesData.find((b) => b.id === busId);

        if (!busObj || !busObj.seats || busObj.seats.length === 0) {
            seatContainer.innerHTML = '<span style="color: #6b7280; font-size: 13px;">Pilih bus yang memiliki kursi aktif terlebih dahulu.</span>';
            calculateTotal();
            return;
        }

        if (!scheduleId) {
            seatContainer.innerHTML = '<span style="color: #6b7280; font-size: 13px;">Pilih jadwal keberangkatan untuk melihat ketersediaan kursi.</span>';
            calculateTotal();
            return;
        }

        const bookedIds = (bookedSeatsBySchedule[scheduleId] || []).map((id) => parseInt(id, 10));
        seatContainer.innerHTML = '';

        busObj.seats.forEach((seat) => {
            const isBooked = bookedIds.includes(parseInt(seat.id, 10));
            const isChecked = !isBooked && oldSeatIds.includes(parseInt(seat.id, 10));

            const label = document.createElement('label');
            label.className = 'seat-item' + (isBooked ? ' booked' : '');

            const checkbox = document.createElement('input');
            checkbox.type = 'checkbox';
            checkbox.name = 'seat_ids[]';
            checkbox.value = seat.id;
            checkbox.disabled = isBooked;
            checkbox.checked = isChecked;
            checkbox.addEventListener('change', calculateTotal);

            const text = document.createElement('span');
            const typeLabel = seat.seat_type ? ` (${seat.seat_type})` : '';
            text.textContent = seat.seat_number + typeLabel + (isBooked ? ' - Terpesan' : '');

            label.appendChild(checkbox);
            label.appendChild(text);
            seatContainer.appendChild(label);
        });

        calculateTotal();
    }

    function calculateTotal() {
        const service = serviceSelect.value;
        let total = 0;

        if (service === 'bus') {
            const opt = scheduleSelect.selectedOptions[0];
            const seatPrice = opt ? parseFloat(opt.dataset.price || 0) : 0;
            const checkedSeats = seatContainer.querySelectorAll('input[name="seat_ids[]"]:checked').length;
            if (checkedSeats > 0) {
                passengersInput.value = checkedSeats;
            }
            total = seatPrice * checkedSeats;
        } else {
            const opt = carSelect.selectedOptions[0];
            const dailyPrice = opt ? parseFloat(opt.dataset.price || 0) : 0;
            let days = 1;
            if (startDateInput.value) {
                const start = new Date(startDateInput.value + 'T00:00:00');
                const end = new Date((endDateInput.value || startDateInput.value) + 'T00:00:00');
                if (!isNaN(start) && !isNaN(end) && end >= start) {
                    days = Math.floor((end - start) / (1000 * 60 * 60 * 24)) + 1;
                }
            }
            total = dailyPrice * days;
        }

        totalText.textContent = formatRupiah(total);
    }

    function syncServiceMode() {
        const service = serviceSelect.value;
        if (service === 'bus') {
            carWrapper.classList.add('hidden-section');
            busWrapper.classList.remove('hidden-section');
            busSection.classList.remove('hidden-section');
            endDateWrapper.classList.add('hidden-section');
            passengersWrapper.classList.add('hidden-section');

            carSelect.required = false;
            busSelect.required = true;
            scheduleSelect.required = true;
            vehicleIdInput.value = busSelect.value;

            filterSchedulesByBus();
            renderSeats();
        } else {
            carWrapper.classList.remove('hidden-section');
            busWrapper.classList.add('hidden-section');
            busSection.classList.add('hidden-section');
            endDateWrapper.classList.remove('hidden-section');
            passengersWrapper.classList.remove('hidden-section');

            carSelect.required = true;
            busSelect.required = false;
            scheduleSelect.required = false;
            vehicleIdInput.value = carSelect.value;

            calculateTotal();
        }
    }

    serviceSelect.addEventListener('change', syncServiceMode);

    carSelect.addEventListener('change', function () {
        if (serviceSelect.value === 'car') {
            vehicleIdInput.value = this.value;
        }
        calculateTotal();
    });

    busSelect.addEventListener('change', function () {
        if (serviceSelect.value === 'bus') {
            vehicleIdInput.value = this.value;
        }
        filterSchedulesByBus();
        renderSeats();
    });

    scheduleSelect.addEventListener('change', function () {
        const opt = this.selectedOptions[0];
        if (opt && opt.dataset.departureDate) {
            startDateInput.value = opt.dataset.departureDate;
            endDateInput.value = opt.dataset.departureDate;
        }
        renderSeats();
    });

    startDateInput.addEventListener('change', function () {
        if (endDateInput.value && endDateInput.value < this.value) {
            endDateInput.value = this.value;
        }
        endDateInput.min = this.value;
        calculateTotal();
    });

    endDateInput.addEventListener('change', calculateTotal);

    syncServiceMode();
</script>
</body>
</html>
