<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Seat;
use App\Models\ServiceCategory;
use App\Models\Vehicle;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class VehicleController extends Controller
{
    public function index()
    {
        $vehicles = Vehicle::with('category')
            ->latest()
            ->paginate(10);

        return view('admin.vehicles.index', compact('vehicles'));
    }

    public function create()
    {
        $categories = ServiceCategory::orderBy('name')->get();

        return view('admin.vehicles.form', [
            'vehicle' => new Vehicle(),
            'categories' => $categories,
            'isEdit' => false,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => ['nullable', 'exists:service_categories,id'],
            'type' => ['required', Rule::in(['car', 'bus'])],
            'name' => ['required', 'string', 'max:150'],
            'plate_number' => ['required', 'string', 'max:30', 'unique:vehicles,plate_number'],
            'capacity' => ['required', 'integer', 'min:1', 'max:100'],
            'price_per_day' => ['required', 'numeric', 'min:0'],
            'facilities' => ['nullable', 'string', 'max:1000'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:3072'],
            'status' => ['required', Rule::in(['available', 'maintenance', 'inactive'])],
        ]);

        $photoPath = null;
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('vehicles', 'public');
        }

        DB::transaction(function () use ($validated, $photoPath) {
            $vehicle = Vehicle::create([
                'category_id' => $validated['category_id'] ?? null,
                'type' => $validated['type'],
                'name' => $validated['name'],
                'plate_number' => strtoupper($validated['plate_number']),
                'capacity' => $validated['capacity'],
                'price_per_day' => $validated['price_per_day'],
                'facilities' => $validated['facilities'] ?? null,
                'photo_path' => $photoPath,
                'status' => $validated['status'],
            ]);

            if ($vehicle->type === 'bus') {
                for ($i = 1; $i <= (int) $vehicle->capacity; $i++) {
                    Seat::create([
                        'vehicle_id' => $vehicle->id,
                        'seat_number' => 'A' . str_pad((string) $i, 2, '0', STR_PAD_LEFT),
                        'seat_type' => 'regular',
                        'is_active' => true,
                    ]);
                }
            }
        });

        return redirect()
            ->route('admin.vehicles.index')
            ->with('success', 'Data kendaraan berhasil ditambahkan.');
    }

    public function edit(Vehicle $vehicle)
    {
        $categories = ServiceCategory::orderBy('name')->get();

        return view('admin.vehicles.form', [
            'vehicle' => $vehicle,
            'categories' => $categories,
            'isEdit' => true,
        ]);
    }

    public function update(Request $request, Vehicle $vehicle)
    {
        $validated = $request->validate([
            'category_id' => ['nullable', 'exists:service_categories,id'],
            'type' => ['required', Rule::in(['car', 'bus'])],
            'name' => ['required', 'string', 'max:150'],
            'plate_number' => [
                'required',
                'string',
                'max:30',
                Rule::unique('vehicles', 'plate_number')->ignore($vehicle->id),
            ],
            'capacity' => ['required', 'integer', 'min:1', 'max:100'],
            'price_per_day' => ['required', 'numeric', 'min:0'],
            'facilities' => ['nullable', 'string', 'max:1000'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:3072'],
            'status' => ['required', Rule::in(['available', 'maintenance', 'inactive'])],
        ]);

        $photoPath = $vehicle->photo_path;
        if ($request->hasFile('photo')) {
            if ($photoPath && Storage::disk('public')->exists($photoPath)) {
                Storage::disk('public')->delete($photoPath);
            }
            $photoPath = $request->file('photo')->store('vehicles', 'public');
        }

        $vehicle->update([
            'category_id' => $validated['category_id'] ?? null,
            'type' => $validated['type'],
            'name' => $validated['name'],
            'plate_number' => strtoupper($validated['plate_number']),
            'capacity' => $validated['capacity'],
            'price_per_day' => $validated['price_per_day'],
            'facilities' => $validated['facilities'] ?? null,
            'photo_path' => $photoPath,
            'status' => $validated['status'],
        ]);

        return redirect()
            ->route('admin.vehicles.index')
            ->with('success', 'Data kendaraan berhasil diperbarui.');
    }

    public function destroy(Vehicle $vehicle)
    {
        if ($vehicle->bookings()->whereIn('booking_status', ['pending', 'confirmed'])->exists()) {
            return back()->withErrors([
                'vehicle' => 'Kendaraan masih memiliki pemesanan aktif dan tidak dapat dihapus.',
            ]);
        }

        if ($vehicle->photo_path && Storage::disk('public')->exists($vehicle->photo_path)) {
            Storage::disk('public')->delete($vehicle->photo_path);
        }

        $vehicle->delete();

        return redirect()
            ->route('admin.vehicles.index')
            ->with('success', 'Data kendaraan berhasil dihapus.');
    }
}

