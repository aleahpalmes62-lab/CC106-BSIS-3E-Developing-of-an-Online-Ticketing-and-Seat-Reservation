
@extends('layouts.app')

@section('title', isset($trip) ? 'Edit Bus Trip' : 'Add New Trip')
@section('heading', isset($trip) ? 'Edit Bus Trip' : 'Add New Trip')

@section('content')
@php
    $editing = isset($trip);
@endphp

<div class="container-fluid py-3">

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <h5 class="fw-bold mb-4">
                {{ $editing ? 'Update Trip Information' : 'Enter Trip Information' }}
            </h5>

            <form
                action="{{ $editing ? route('admin.trips.update', $trip->id) : route('admin.trips.store') }}"
                method="POST"
            >
                @csrf

                @if($editing)
                    @method('PUT')
                @endif

                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Bus Name</label>
                        <input
                            type="text"
                            name="bus_name"
                            class="form-control"
                            value="{{ old('bus_name', $trip->bus_name ?? '') }}"
                            placeholder="Enter bus name"
                            required
                        >
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Travel Date</label>
                        <input
                            type="date"
                            name="travel_date"
                            class="form-control"
                            value="{{ old('travel_date', isset($trip) ? \Carbon\Carbon::parse($trip->travel_date)->format('Y-m-d') : '') }}"
                            {{ !$editing ? 'min=' . date('Y-m-d') : '' }}
                            required
                        >
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Origin</label>
                        <select name="origin" class="form-select" required>
                            <option value="">Select Origin</option>
                            @foreach($places as $place)
                                <option value="{{ $place }}"
                                    {{ old('origin', $trip->origin ?? '') == $place ? 'selected' : '' }}>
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
                                    {{ old('destination', $trip->destination ?? '') == $place ? 'selected' : '' }}>
                                    {{ $place }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Departure Time</label>
                        <input
                            type="time"
                            name="departure_time"
                            class="form-control"
                            value="{{ old('departure_time', isset($trip) ? substr($trip->departure_time, 0, 5) : '') }}"
                            required
                        >
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Arrival Time</label>
                        <input
                            type="time"
                            name="arrival_time"
                            class="form-control"
                            value="{{ old('arrival_time', isset($trip) && $trip->arrival_time ? substr($trip->arrival_time, 0, 5) : '') }}"
                        >
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Fare (₱)</label>
                        <input
                            type="number"
                            name="fare"
                            class="form-control"
                            value="{{ old('fare', $trip->fare ?? '') }}"
                            min="0"
                            step="0.01"
                            required
                        >
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Total Seats</label>
                        <input
                            type="number"
                            name="total_seats"
                            class="form-control"
                            value="{{ old('total_seats', $trip->total_seats ?? 40) }}"
                            min="1"
                            required
                        >
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold d-block">Trip Status</label>
                        <div class="form-check mt-2">
                            <input
                                type="checkbox"
                                name="is_active"
                                value="1"
                                class="form-check-input"
                                id="is_active"
                                {{ old('is_active', $trip->is_active ?? true) ? 'checked' : '' }}
                            >
                            <label class="form-check-label" for="is_active">
                                Active (Available for passengers)
                            </label>
                        </div>
                    </div>

                </div>

                <hr class="my-4">

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        {{ $editing ? 'Update Trip' : 'Save Trip' }}
                    </button>

                    <a href="{{ route('admin.trips.index') }}" class="btn btn-outline-secondary">
                        Cancel
                    </a>
                </div>

            </form>
        </div>
    </div>
</div>
@endsection
