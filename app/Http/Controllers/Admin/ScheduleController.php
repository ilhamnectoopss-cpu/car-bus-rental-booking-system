<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Route as TravelRoute;
use App\Models\Schedule;
use App\Models\Seat;
use App\Models\Vehicle;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ScheduleController extends Controller
{
    public function index()
    {
        $schedules = Schedule::with(['vehicle.seats', 'route'])
            ->latest('departure_at')
            ->paginate(10);

        return view('admin.schedules.index', compact('schedules'));
    }

    public function create()
    {
        $buses = Vehicle::where('type', 'bus')->orderBy('name')->get();
        $routes = TravelRoute::orderBy('id')->get();

        return view('admin.schedules.form', [
            'schedule' => new Schedule(),
            'buses' => $buses,
            'routes' => $routes,
            'isEdit' => false,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'vehicle_id' => ['required', 'exists:vehicles,id'],
            'route_id' => ['required', 'exists:routes,id'],
            'departure_at' => ['required', 'date'],
            'arrival_at' => ['nullable', 'date', 'after:departure_at'],
            'price' => ['required', 'numeric', 'min:0'],
            'status' => ['required', Rule::in(['scheduled', 'departed', 'completed', 'cancelled'])],
        ]);

        $vehicle = Vehicle::findOrFail($validated['vehicle_id']);
        if ($vehicle->type !== 'bus') {
            return back()
                ->withErrors(['vehicle_id' => 'Jadwal keberangkatan hanya berlaku untuk kendaraan bertipe bus.'])
                ->withInput();
        }

        Schedule::create($validated);

        return redirect()
            ->route('admin.schedules.index')
            ->with('success', 'Jadwal keberangkatan berhasil ditambahkan.');
    }

    public function edit(Schedule $schedule)
    {
        $schedule->load('vehicle.seats');
        $buses = Vehicle::where('type', 'bus')->orderBy('name')->get();
        $routes = TravelRoute::orderBy('id')->get();

        return view('admin.schedules.form', [
            'schedule' => $schedule,
            'buses' => $buses,
            'routes' => $routes,
            'isEdit' => true,
        ]);
    }

    public function update(Request $request, Schedule $schedule)
    {
        $validated = $request->validate([
            'vehicle_id' => ['required', 'exists:vehicles,id'],
            'route_id' => ['required', 'exists:routes,id'],
            'departure_at' => ['required', 'date'],
            'arrival_at' => ['nullable', 'date', 'after:departure_at'],
            'price' => ['required', 'numeric', 'min:0'],
            'status' => ['required', Rule::in(['scheduled', 'departed', 'completed', 'cancelled'])],
        ]);

        $vehicle = Vehicle::findOrFail($validated['vehicle_id']);
        if ($vehicle->type !== 'bus') {
            return back()
                ->withErrors(['vehicle_id' => 'Jadwal keberangkatan hanya berlaku untuk kendaraan bertipe bus.'])
                ->withInput();
        }

        $schedule->update($validated);

        return redirect()
            ->route('admin.schedules.index')
            ->with('success', 'Jadwal keberangkatan berhasil diperbarui.');
    }

    public function destroy(Schedule $schedule)
    {
        if ($schedule->bookings()->whereIn('booking_status', ['pending', 'confirmed'])->exists()) {
            return back()->withErrors([
                'schedule' => 'Jadwal masih memiliki pemesanan aktif dan tidak dapat dihapus.',
            ]);
        }

        $schedule->delete();

        return redirect()
            ->route('admin.schedules.index')
            ->with('success', 'Jadwal keberangkatan berhasil dihapus.');
    }

    public function storeSeat(Request $request, Schedule $schedule)
    {
        $validated = $request->validate([
            'seat_number' => [
                'required',
                'string',
                'max:20',
                Rule::unique('seats', 'seat_number')->where('vehicle_id', $schedule->vehicle_id),
            ],
            'seat_type' => ['nullable', 'string', 'max:30'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        Seat::create([
            'vehicle_id' => $schedule->vehicle_id,
            'seat_number' => strtoupper(trim($validated['seat_number'])),
            'seat_type' => $validated['seat_type'] ?: 'regular',
            'is_active' => $request->boolean('is_active', true),
        ]);

        return back()->with('success', 'Nomor kursi bus berhasil ditambahkan.');
    }

    public function destroySeat(Schedule $schedule, Seat $seat)
    {
        abort_unless((int) $seat->vehicle_id === (int) $schedule->vehicle_id, 404);

        if ($seat->bookingSeats()->whereHas('booking', fn ($q) => $q->whereIn('booking_status', ['pending', 'confirmed']))->exists()) {
            return back()->withErrors([
                'seat' => 'Kursi sedang terpakai pada pemesanan aktif dan tidak dapat dihapus.',
            ]);
        }

        $seat->delete();

        return back()->with('success', 'Nomor kursi bus berhasil dihapus.');
    }
}

