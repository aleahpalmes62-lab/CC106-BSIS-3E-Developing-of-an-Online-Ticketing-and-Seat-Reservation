<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TripController extends Controller
{
    public function search(Request $request)
    {
        // Show search form if no search details are submitted
        if (!$request->has('from')) {
            return view('trips.search');
        }

        $validated = $request->validate([
            'from' => 'required|string',
            'to' => 'required|string|different:from',
            'travel_date' => 'required|date|after_or_equal:today',
            'passengers' => 'required|integer|min:1|max:4',
        ]);

        $trips = DB::table('trips')
            ->where('origin', $validated['from'])
            ->where('destination', $validated['to'])
            ->whereDate('travel_date', $validated['travel_date'])
            ->where('is_active', true)
            ->orderBy('departure_time', 'asc')
            ->get();

        return view('trips.trip', [
            'trips' => $trips,
            'from' => $validated['from'],
            'to' => $validated['to'],
            'travel_date' => $validated['travel_date'],
            'passengers' => $validated['passengers'],
        ]);
    }
}
