<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Route as TravelRoute;
use Illuminate\Http\Request;

class RouteController extends Controller
{
    public function index()
    {
        $routes = TravelRoute::latest()->paginate(10);

        return view('admin.routes.index', compact('routes'));
    }

    public function create()
    {
        return view('admin.routes.form', [
            'route' => new TravelRoute([
                'is_active' => true,
                'ticket_price' => 0,
            ]),
            'isEdit' => false,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'origin' => ['required', 'string', 'max:150'],
            'destination' => ['required', 'string', 'max:150'],
            'pickup_location' => ['nullable', 'string', 'max:255'],
            'dropoff_location' => ['nullable', 'string', 'max:255'],
            'distance_km' => ['nullable', 'numeric', 'min:0'],
            'estimated_minutes' => ['nullable', 'integer', 'min:1'],
            'ticket_price' => ['required', 'numeric', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        TravelRoute::create([
            'origin' => $validated['origin'],
            'destination' => $validated['destination'],
            'pickup_location' => $validated['pickup_location'] ?? null,
            'dropoff_location' => $validated['dropoff_location'] ?? null,
            'distance_km' => $validated['distance_km'] ?? null,
            'estimated_minutes' => $validated['estimated_minutes'] ?? null,
            'ticket_price' => $validated['ticket_price'],
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()
            ->route('admin.routes.index')
            ->with('success', 'Rute perjalanan berhasil ditambahkan.');
    }

    public function edit(TravelRoute $route)
    {
        return view('admin.routes.form', [
            'route' => $route,
            'isEdit' => true,
        ]);
    }

    public function update(Request $request, TravelRoute $route)
    {
        $validated = $request->validate([
            'origin' => ['required', 'string', 'max:150'],
            'destination' => ['required', 'string', 'max:150'],
            'pickup_location' => ['nullable', 'string', 'max:255'],
            'dropoff_location' => ['nullable', 'string', 'max:255'],
            'distance_km' => ['nullable', 'numeric', 'min:0'],
            'estimated_minutes' => ['nullable', 'integer', 'min:1'],
            'ticket_price' => ['required', 'numeric', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $route->update([
            'origin' => $validated['origin'],
            'destination' => $validated['destination'],
            'pickup_location' => $validated['pickup_location'] ?? null,
            'dropoff_location' => $validated['dropoff_location'] ?? null,
            'distance_km' => $validated['distance_km'] ?? null,
            'estimated_minutes' => $validated['estimated_minutes'] ?? null,
            'ticket_price' => $validated['ticket_price'],
            'is_active' => $request->boolean('is_active', false),
        ]);

        return redirect()
            ->route('admin.routes.index')
            ->with('success', 'Rute perjalanan berhasil diperbarui.');
    }

    public function destroy(TravelRoute $route)
    {
        if ($route->schedules()->exists() || $route->bookings()->exists()) {
            return back()->withErrors([
                'route' => 'Rute masih digunakan pada jadwal atau data pemesanan sehingga tidak dapat dihapus.',
            ]);
        }

        $route->delete();

        return redirect()
            ->route('admin.routes.index')
            ->with('success', 'Rute perjalanan berhasil dihapus.');
    }
}