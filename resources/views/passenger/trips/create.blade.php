@extends('layouts.app')

@section('title', 'Submit a Trip')
@section('heading', 'Submit a Trip Request')

@section('content')
<div class="container py-3">
    <div class="card border-0 shadow-sm mx-auto" style="max-width: 850px;">
        <div class="card-body p-4">

            <p class="text-secondary">
                Fill out the details below to submit your proposed bus trip.
                The admin will review your request.
            </p>

            @if($errors->any())
                <div class="alert alert-danger">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('passenger.trips.store') }}" method="POST">
                @csrf

                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Bus Name</label>
                        <input type="text" name="bus_name"
                            class="form-control"
                            value="{{ old('bus_name') }}"
                            placeholder="Enter bus name" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Travel Date</label>
                        <input type="date" name="travel_date"
                            class="form-control"
                            min="{{ date('Y-m-d') }}"
                            value="{{ old('travel_date') }}" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Origin</label>
                        <select name="origin" class="form-select" required>
                            <option value="">Select Origin</option>
                            @foreach($places as $place)
                                <option value="{{ $place }}"
                                    {{ old('origin') == $place ? 'selected' : '' }}>
                                    {{ $place }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Destination</label>
                        <select name="destination" class="form-select" required>
                            <option value="">Select Destination</option>
                            @foreach($places as $place)
                                <option value="{{ $place }}"
                                    {{ old('destination') == $place ? 'selected' : '' }}>
                                    {{ $place }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Departure Time</label>
                        <input type="time" name="departure_time"
                            class="form-control"
                            value="{{ old('departure_time') }}" required>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Arrival Time</label>
                        <input type="time" name="arrival_time"
                            class="form-control"
                            value="{{ old('arrival_time') }}">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Fare (₱)</label>
                        <input type="number" name="fare"
                            class="form-control"
                            min="0" step="0.01"
                            value="{{ old('fare') }}" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Total Seats</label>
                        <input type="number" name="total_seats"
                            class="form-control"
                            min="1" value="{{ old('total_seats', 40) }}" required>
                    </div>

                </div>

                <div class="d-flex gap-2 mt-4">
                    <button type="submit" class="btn btn-primary">
                        Submit for Admin Review
                    </button>

                    <a href="{{ route('dashboard') }}"
                       class="btn btn-outline-secondary">
                        Cancel
                    </a>
                </div>

            </form>
        </div>
    </div>
</div>
@endsection