@extends('ticket.layout')

@section('title', 'Trip Schedules')

@section('content')

<h1>Available Trip Schedules</h1>

<p class="muted">
    Choose a schedule to continue to seat selection.
</p>

@if($trips->isEmpty())

    <div class="card">
        No scheduled trips found.
        Please try another date or check again later.
    </div>

@endif

@foreach($trips as $trip)

<div class="card grid" style="align-items:center">

    <div>
        <strong>
            {{ $trip->origin }} to {{ $trip->destination }}
        </strong>

        <div class="muted">
            {{ \Carbon\Carbon::parse($trip->travel_date)->format('M d, Y') }}
            ·
            {{ $trip->departure_time }}
        </div>
    </div>

    <div>
        <span class="pill">
            {{ $trip->is_active ? 'Active' : 'Inactive' }}
        </span>

        <p class="muted">
            {{ $trip->bus_name }}
            ·
            {{ $trip->total_seats }} seats
        </p>

        <p>
            Fare: ₱{{ number_format($trip->fare, 2) }}
        </p>
    </div>

</div>

@endforeach

@endsection