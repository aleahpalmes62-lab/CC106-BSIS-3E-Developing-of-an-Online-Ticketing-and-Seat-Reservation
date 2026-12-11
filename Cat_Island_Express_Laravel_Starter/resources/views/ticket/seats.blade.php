@extends('ticket.layout')
@section('title','Select Your Seat')
@section('content')
<h1>Select Your Seat</h1><p class="muted">{{ $trip->route }} · {{ $trip->departure_date }} · {{ $trip->departure_time }}</p>
<div class="card"><p><span class="pill">Available</span> &nbsp; <span style="color:#9299a4">● Booked</span> &nbsp; <span style="color:#d4a900">● Selected</span></p>
<form method="POST" action="{{ route('book',$trip) }}">@csrf
<div style="max-width:360px;margin:20px auto;text-align:center;background:#f5f7fa;border-radius:18px;padding:18px">
 <div style="background:#dff5f5;padding:10px;border-radius:8px;margin-bottom:18px">DRIVER AREA</div>
 <div class="grid" style="grid-template-columns:1fr 1fr;gap:8px">
 @for($seat=1;$seat<=$trip->capacity;$seat++)
  <label class="seat {{ in_array($seat,$bookedSeats) ? 'taken' : '' }}">
   @if(in_array($seat,$bookedSeats)){{ sprintf('%02d',$seat) }} <input type="radio" disabled>
   @else <input type="radio" name="seat_number" value="{{ $seat }}" required>{{ sprintf('%02d',$seat) }} @endif
  </label>
 @endfor
 </div>
</div>
<div class="grid">
 <label class="field">Passenger Name<input name="passenger_name" required placeholder="Enter full name"></label>
 <label class="field">Email Address<input type="email" name="passenger_email" required placeholder="name@example.com"></label>
</div>
<button class="btn" type="submit">Confirm Seat and Book</button>
</form></div>
@endsection
