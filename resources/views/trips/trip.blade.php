
@extends('layouts.app')

@section('title', 'Available Trips')
@section('heading', 'Available Trips')

@section('content')

<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <h5 class="fw-bold text-primary mb-3">
            <i class="bi bi-search"></i> Your Trip Search
        </h5>

        <div class="row g-3">
            <div class="col-md-3">
                <small class="text-muted">From</small>
                <div class="fw-bold">{{ $from }}</div>
            </div>

            <div class="col-md-3">
                <small class="text-muted">To</small>
                <div class="fw-bold">{{ $to }}</div>
            </div>

            <div class="col-md-3">
                <small class="text-muted">Travel Date</small>
                <div class="fw-bold">{{ \Carbon\Carbon::parse($travel_date)->format('F d, Y') }}</div>
            </div>

            <div class="col-md-3">
                <small class="text-muted">Passengers</small>
                <div class="fw-bold">{{ $passengers }}</div>
            </div>
        </div>
    </div>
</div>

<h5 class="fw-bold mb-3">Available Bus Trips</h5>

@if($trips->isEmpty())

    <div class="alert alert-warning">
        <i class="bi bi-exclamation-circle"></i>
        No available trips found for your selected route and date.
        Please try another travel date.
    </div>

@else

    <div class="row g-3">

        @foreach($trips as $trip)

            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">

                        <div class="row align-items-center g-3">

                            <div class="col-md-3">
                                <div class="text-muted small">Bus</div>
                                <h5 class="fw-bold text-primary mb-0">
                                    <i class="bi bi-bus-front"></i>
                                    {{ $trip->bus_name }}
                                </h5>
                            </div>

                            <div class="col-md-3">
                                <div class="text-muted small">Departure</div>
                                <h5 class="fw-bold mb-0">
                                    {{ \Carbon\Carbon::parse($trip->departure_time)->format('h:i A') }}
                                </h5>

                                @if($trip->arrival_time)
                                    <small class="text-muted">
                                        Arrival:
                                        {{ \Carbon\Carbon::parse($trip->arrival_time)->format('h:i A') }}
                                    </small>
                                @endif
                            </div>

                            <div class="col-md-2">
                                <div class="text-muted small">Fare / Passenger</div>
                                <h5 class="fw-bold text-success mb-0">
                                    ₱{{ number_format($trip->fare, 2) }}
                                </h5>
                            </div>

                            <div class="col-md-2">
                                <div class="text-muted small">Total Seats</div>
                                <h5 class="fw-bold mb-0">
                                    {{ $trip->total_seats }}
                                </h5>
                            </div>

                            <div class="col-md-2">
                                <button type="button"
                                    class="btn btn-primary w-100"
                                    disabled>
                                    Select Trip
                                </button>
                                <small class="text-muted">
                                    Booking step will be added next.
                                </small>
                            </div>

                        </div>

                    </div>
                </div>
            </div>

        @endforeach

    </div>

@endif

<div class="mt-4">
    <a href="{{ route('trips.search') }}" class="btn btn-outline-primary">
        <i class="bi bi-arrow-left"></i> Back to Search
    </a>
</div>

@endsection
