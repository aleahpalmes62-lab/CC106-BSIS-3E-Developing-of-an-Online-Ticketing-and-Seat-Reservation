<?php

namespace App\Http\Controllers;

use App\Models\Trip;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class TicketController extends Controller
{
    public function home()
    {
        return view('ticket.home');
    }

    public function trips(Request $request)
    {
        $request->validate([
            'from' => 'nullable|string|max:80',
            'to' => 'nullable|string|max:80',
            'date' => 'nullable|date',
        ]);

        $query = Trip::query()->where('status', 'Scheduled');
        if ($request->filled('from') && $request->filled('to')) {
            $query->where('route', 'like', '%'.$request->from.'%'.$request->to.'%');
        }
        if ($request->filled('date')) {
            $query->whereDate('departure_date', $request->date);
        }

        $trips = $query->orderBy('departure_date')->orderBy('departure_time')->get();
        return view('ticket.trips', compact('trips'));
    }

    public function seats(Trip $trip)
    {
        $bookedSeats = $trip->bookings()->whereIn('status', ['Confirmed', 'Pending'])->pluck('seat_number')->all();
        return view('ticket.seats', compact('trip', 'bookedSeats'));
    }

    public function book(Request $request, Trip $trip)
    {
        $data = $request->validate([
            'passenger_name' => 'required|string|max:120',
            'passenger_email' => 'required|email|max:150',
            'seat_number' => 'required|integer|min:1|max:'.$trip->capacity,
        ]);

        $alreadyTaken = $trip->bookings()
            ->where('seat_number', $data['seat_number'])
            ->whereIn('status', ['Confirmed', 'Pending'])
            ->exists();

        if ($alreadyTaken) {
            return back()->withErrors(['seat_number' => 'This seat has already been reserved. Please choose another seat.']);
        }

        $booking = Booking::create([
            'trip_id' => $trip->id,
            'passenger_name' => $data['passenger_name'],
            'passenger_email' => $data['passenger_email'],
            'seat_number' => $data['seat_number'],
            'reference' => 'CIE-'.now()->format('Ymd').'-'.Str::upper(Str::random(5)),
            'status' => 'Confirmed',
        ]);

        return redirect()->route('ticket', $booking);
    }

    public function ticket(Booking $booking)
    {
        $booking->load('trip');
        return view('ticket.confirmation', compact('booking'));
    }

    public function admin()
    {
        $trips = Trip::withCount('bookings')->latest()->get();
        $bookings = Booking::with('trip')->latest()->take(20)->get();
        $stats = [
            'trips' => Trip::count(),
            'buses' => Trip::distinct('bus_name')->count('bus_name'),
            'bookings' => Booking::count(),
            'users' => Booking::distinct('passenger_email')->count('passenger_email'),
        ];
        return view('ticket.admin', compact('trips', 'bookings', 'stats'));
    }

    public function storeTrip(Request $request)
    {
        $data = $request->validate([
            'route' => 'required|string|max:120',
            'departure_date' => 'required|date',
            'departure_time' => 'required',
            'bus_name' => 'required|string|max:60',
            'capacity' => 'required|integer|min:1|max:60',
        ]);
        $data['status'] = 'Scheduled';
        Trip::create($data);
        return back()->with('success', 'Trip schedule added successfully.');
    }

    public function updateBooking(Request $request, Booking $booking)
    {
        $data = $request->validate(['status' => 'required|in:Confirmed,Pending,Cancelled']);
        $booking->update($data);
        return back()->with('success', 'Reservation status updated.');
    }
}
