
@extends('layouts.app')

@section('title', 'Search Trips')
@section('heading', 'Find Your Trip')

@section('content')
<div class="container py-4">
    <div class="card border-0 shadow-sm mx-auto" style="max-width: 750px;">
        <div class="card-body p-4">
            <h3 class="fw-bold text-primary mb-2">
                Search Available Trips
            </h3>

            <p class="text-muted mb-4">
                Select your origin and destination to find available bus trips.
            </p>

            <form action="{{ route('trips.search') }}" method="GET">
                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="form-label fw-bold">From (Origin)</label>
                        <select name="from" class="form-select" required>
                            <option value="">Select Origin</option>
                            @foreach (['Pandan', 'Virac', 'Caramoran', 'Panganiban'] as $place)
                                <option value="{{ $place }}"
                                    {{ request('from') == $place ? 'selected' : '' }}>
                                    {{ $place }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold">To (Destination)</label>
                        <select name="to" class="form-select" required>
                            <option value="">Select Destination</option>
                            @foreach (['Pandan', 'Virac', 'Caramoran', 'Panganiban'] as $place)
                                <option value="{{ $place }}"
                                    {{ request('to') == $place ? 'selected' : '' }}>
                                    {{ $place }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold">Travel Date</label>
                        <input type="date" name="travel_date"
                            class="form-control"
                            min="{{ date('Y-m-d') }}"
                            value="{{ request('travel_date') }}" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold">Passengers</label>
                        <select name="passengers" class="form-select" required>
                            @foreach ([1, 2, 3, 4] as $number)
                                <option value="{{ $number }}"
                                    {{ request('passengers', 1) == $number ? 'selected' : '' }}>
                                    {{ $number }} {{ $number == 1 ? 'Passenger' : 'Passengers' }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-12 mt-4">
                        <button type="submit" class="btn btn-primary w-100 py-2">
                            Search Trips
                        </button>
                    </div>

                </div>
            </form>
        </div>
    </div>
</div>
@endsection
