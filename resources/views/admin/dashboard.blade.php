@extends('layouts.app')

@section('title', 'Admin Dashboard')
@section('heading', 'Administrator Dashboard')

@section('content')

<div class="welcome-banner mb-4">
    <div>
        <div class="small text-white-50 mb-2">
            {{ now()->format('l, F j, Y') }}
        </div>
        <h2 class="h4 fw-bold mb-2">
            Welcome, {{ auth()->user()->name }}!
        </h2>
        <p class="mb-0 opacity-75">
            Manage trips, passenger bookings, and travel records.
        </p>
    </div>
    <div class="welcome-icon">
        <i class="bi bi-bus-front"></i>
    </div>
</div>

<div class="row g-3 mb-4">

    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div>
                <div class="text-secondary small mb-2">Total Trips</div>
                <div class="stat-number">{{ $totalTrips }}</div>
            </div>
            <div class="stat-icon icon-primary">
                <i class="bi bi-bus-front"></i>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div>
                <div class="text-secondary small mb-2">Total Bookings</div>
                <div class="stat-number">{{ $totalBookings }}</div>
            </div>
            <div class="stat-icon icon-success">
                <i class="bi bi-ticket-perforated"></i>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div>
                <div class="text-secondary small mb-2">Registered Passengers</div>
                <div class="stat-number">{{ $totalPassengers }}</div>
            </div>
            <div class="stat-icon icon-primary">
                <i class="bi bi-people"></i>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div>
                <div class="text-secondary small mb-2">Pending Bookings</div>
                <div class="stat-number">{{ $pendingBookings }}</div>
            </div>
            <div class="stat-icon icon-warning">
                <i class="bi bi-hourglass-split"></i>
            </div>
        </div>
    </div>

</div>

<div class="card content-card">
    <div class="card-header">
        <h3 class="card-title fw-semibold mb-0">Recent Bookings</h3>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>Reference</th>
                        <th>Passenger</th>
                        <th>Route</th>
                        <th>Travel Date</th>
                        <th>Passengers</th>
                        <th>Total Fare</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($recentBookings as $booking)
                        <tr>
                            <td class="fw-semibold">
                                {{ $booking->booking_reference }}
                            </td>

                            <td>
                                {{ $booking->passenger_name ?? 'N/A' }}
                            </td>

                            <td>
                                {{ $booking->origin }} - {{ $booking->destination }}
                            </td>

                            <td>
                                {{ \Carbon\Carbon::parse($booking->travel_date)->format('M d, Y') }}
                            </td>

                            <td>{{ $booking->passengers }}</td>

                            <td>
                                ₱{{ number_format($booking->total_fare, 2) }}
                            </td>

                            <td>
                                @if($booking->status === 'pending')
                                    <span class="badge bg-warning text-dark">Pending</span>
                                @elseif($booking->status === 'approved')
                                    <span class="badge bg-success">Approved</span>
                                @elseif($booking->status === 'rejected')
                                    <span class="badge bg-danger">Rejected</span>
                                @else
                                    <span class="badge bg-secondary">
                                        {{ ucfirst($booking->status) }}
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-secondary py-5">
                                No bookings available yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection