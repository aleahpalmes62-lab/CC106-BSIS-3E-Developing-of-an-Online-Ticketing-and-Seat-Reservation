@extends('ticket.layout')
@section('title','Booking Confirmed')
@section('content')
<div class="card" style="max-width:620px;margin:20px auto;text-align:center">
 <div style="font-size:56px;color:#16a34a">✓</div><h1 style="color:#126fc4">Booking Confirmed!</h1>
 <p>Thank you for choosing Cat Island Express.</p>
 <div style="background:#f4f6f9;padding:14px;border-radius:12px;text-align:left;margin:20px 0">
  <p><strong>Booking Reference:</strong> {{ $booking->reference }}</p>
  <p><strong>Passenger:</strong> {{ $booking->passenger_name }}</p>
  <p><strong>Route:</strong> {{ $booking->trip->route }}</p>
  <p><strong>Departure:</strong> {{ $booking->trip->departure_date }} · {{ $booking->trip->departure_time }}</p>
  <p><strong>Bus:</strong> {{ $booking->trip->bus_name }}</p>
  <p><strong>Seat:</strong> {{ sprintf('%02d',$booking->seat_number) }}</p>
  <p><strong>Status:</strong> {{ $booking->status }}</p>
 </div>
 <p class="muted">This prototype displays a booking reference. Connect a QR-code package to generate a scannable ticket.</p>
 <button class="btn no-print" onclick="window.print()">Print / Save as PDF</button>
 <a class="btn dark no-print" href="{{ route('home') }}">Back to Home</a>
</div>
@endsection
