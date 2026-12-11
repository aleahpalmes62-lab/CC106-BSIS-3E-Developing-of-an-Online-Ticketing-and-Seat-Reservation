
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PassengerTripController extends Controller
{
    private function places()
    {
        return ['Pandan', 'Virac', 'Caramoran', 'Panganiban'];
    }

    public function create()
    {
        $places = $this->places();

        return view('passenger.trips.create', compact('places'));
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

        $validated['submitted_by'] = $request->user()->id;
        $validated['approval_status'] = 'pending';
        $validated['is_active'] = false;
        $validated['created_at'] = now();
        $validated['updated_at'] = now();

        DB::table('trips')->insert($validated);

        return redirect()
            ->route('dashboard')
            ->with('success', 'Your trip proposal was submitted. Please wait for admin approval.');
    }
}
