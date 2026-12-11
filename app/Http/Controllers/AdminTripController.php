<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminTripController extends Controller
{
    private function places()
    {
        return ['Pandan', 'Virac', 'Caramoran', 'Panganiban'];
    }

    public function index()
    {
        $trips = DB::table('trips')
            ->orderBy('travel_date', 'desc')
            ->orderBy('departure_time')
            ->get();

        return view('admin.trips.index', compact('trips'));
    }

    public function create()
    {
        $places = $this->places();

        return view('admin.trips.form', compact('places'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'bus_name' => 'required|string|max:255',
            'origin' => 'required|in:Pandan,Virac,Caramoran,Panganiban',
            'destination' => 'required|in:Pandan,Virac,Caramoran,Panganiban|different:origin',
            'travel_date' => 'required|date|after_or_equal:today',
            'departure_time' => 'required|date_format:H:i',
            'arrival_time' => 'nullable|date_format:H:i',
            'fare' => 'required|numeric|min:0',
            'total_seats' => 'required|integer|min:1',
        ]);

        $validated['is_active'] = $request->boolean('is_active');
        $validated['created_at'] = now();
        $validated['updated_at'] = now();

        DB::table('trips')->insert($validated);

        return redirect()
            ->route('admin.trips.index')
            ->with('success', 'Bus trip added successfully!');
    }

    public function show(string $id)
    {
        abort(404);
    }

    public function edit(string $id)
    {
        $trip = DB::table('trips')->where('id', $id)->first();

        abort_if(!$trip, 404);

        $places = $this->places();

        return view('admin.trips.form', compact('trip', 'places'));
    }

    public function update(Request $request, string $id)
    {
        $trip = DB::table('trips')->where('id', $id)->first();

        abort_if(!$trip, 404);

        $validated = $request->validate([
            'bus_name' => 'required|string|max:255',
            'origin' => 'required|in:Pandan,Virac,Caramoran,Panganiban',
            'destination' => 'required|in:Pandan,Virac,Caramoran,Panganiban|different:origin',
            'travel_date' => 'required|date',
            'departure_time' => 'required|date_format:H:i',
            'arrival_time' => 'nullable|date_format:H:i',
            'fare' => 'required|numeric|min:0',
            'total_seats' => 'required|integer|min:1',
        ]);

        $validated['is_active'] = $request->boolean('is_active');
        $validated['updated_at'] = now();

        DB::table('trips')
            ->where('id', $id)
            ->update($validated);

        return redirect()
            ->route('admin.trips.index')
            ->with('success', 'Bus trip updated successfully!');
    }

    public function destroy(string $id)
    {
        $trip = DB::table('trips')->where('id', $id)->first();

        abort_if(!$trip, 404);

        $hasBookings = DB::table('bookings')
            ->where('trip_id', $id)
            ->exists();

        if ($hasBookings) {
            return back()->with(
                'error',
                'This trip has bookings and cannot be deleted. You can deactivate it instead.'
            );
        }

        DB::table('trips')->where('id', $id)->delete();

        return redirect()
            ->route('admin.trips.index')
            ->with('success', 'Bus trip deleted successfully!');
    }
}
