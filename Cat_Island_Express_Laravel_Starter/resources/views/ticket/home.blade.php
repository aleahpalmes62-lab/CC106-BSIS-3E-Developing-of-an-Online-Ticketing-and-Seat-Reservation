@extends('ticket.layout')
@section('title','Welcome | Cat Island Express')
@section('content')
<section class="hero">
  <p class="muted" style="color:#dceaff">TRAVEL MADE EASY ON CAT ISLAND</p>
  <h1>Welcome to Cat Island Express</h1>
  <p>Book your trip, choose your seat, and keep your ticket details in one convenient place.</p>
  <a class="btn yellow" href="{{ route('trips') }}">Search Trips</a>
</section>
<div class="card">
  <h2>Find Your Trip</h2>
  <form action="{{ route('trips') }}" method="GET" class="grid">
    <label class="field">From<select name="from"><option>Pandan</option><option>Virac</option><option>Caramoran</option><option>Viga</option></select></label>
    <label class="field">To<select name="to"><option>Virac</option><option>Pandan</option><option>Caramoran</option><option>Viga</option></select></label>
    <label class="field">Travel Date<input type="date" name="date" min="{{ date('Y-m-d') }}"></label>
    <div style="align-self:end;padding-bottom:12px"><button class="btn" type="submit">Search Trips</button></div>
  </form>
</div>
<div class="grid">
  <div class="card"><h3>Easy Reservation</h3><p class="muted">Check schedules and reserve a seat online.</p></div>
  <div class="card"><h3>Seat Selection</h3><p class="muted">Choose from the available seats on your bus.</p></div>
  <div class="card"><h3>Digital Ticket</h3><p class="muted">View and print your booking confirmation.</p></div>
</div>
@endsection
