@extends('ticket.layout')
@section('title','Administrator Dashboard')
@section('content')
<section class="hero"><h1>Admin Dashboard</h1><p>Welcome, Administrator! Manage trips, buses, reservations, and passenger information.</p><span>🛡 Administrator Access</span></section>
<h2 style="margin-top:24px">System Overview</h2>
<div class="grid">
 @foreach([['Total Trips',$stats['trips']],['Buses',$stats['buses']],['Reservations',$stats['bookings']],['Registered Passengers',$stats['users']]] as $item)
 <div class="card"><div class="muted">{{ $item[0] }}</div><h2>{{ $item[1] }}</h2></div>
 @endforeach
</div>
<div class="card"><h2>Add New Trip</h2>
<form method="POST" action="{{ route('admin.trips.store') }}" class="grid">@csrf
<label class="field">Route<input name="route" placeholder="Virac - Pandan" required></label>
<label class="field">Departure Date<input type="date" name="departure_date" required></label>
<label class="field">Departure Time<input name="departure_time" type="time" required></label>
<label class="field">Bus Name<input name="bus_name" placeholder="Bus 01" required></label>
<label class="field">Seat Capacity<input name="capacity" type="number" value="32" min="1" max="60" required></label>
<div style="align-self:end;padding-bottom:12px"><button class="btn" type="submit">Save Trip</button></div>
</form></div>
<div class="card"><h2>Manage Trip Schedules</h2><table><tr><th>Route</th><th>Date</th><th>Time</th><th>Bus</th><th>Bookings</th></tr>
@foreach($trips as $trip)<tr><td>{{ $trip->route }}</td><td>{{ $trip->departure_date }}</td><td>{{ $trip->departure_time }}</td><td>{{ $trip->bus_name }}</td><td>{{ $trip->bookings_count }}</td></tr>@endforeach
</table></div>
<div class="card"><h2>Passenger Reservations</h2><table><tr><th>Passenger</th><th>Trip</th><th>Seat</th><th>Reference</th><th>Status</th><th>Update</th></tr>
@foreach($bookings as $booking)<tr><td>{{ $booking->passenger_name }}</td><td>{{ $booking->trip->route }}</td><td>{{ $booking->seat_number }}</td><td>{{ $booking->reference }}</td><td>{{ $booking->status }}</td><td>
<form method="POST" action="{{ route('admin.bookings.status',$booking) }}">@csrf
<select name="status"><option {{ $booking->status==='Confirmed'?'selected':'' }}>Confirmed</option><option {{ $booking->status==='Pending'?'selected':'' }}>Pending</option><option {{ $booking->status==='Cancelled'?'selected':'' }}>Cancelled</option></select><button class="btn" style="padding:7px 12px;margin-top:5px">Update</button></form></td></tr>@endforeach
</table></div>
@endsection
