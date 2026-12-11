
@extends('layouts.app')

@section('title', 'Manage Bus Trips')
@section('heading', 'Manage Bus Trips')

@section('action')
<a href="{{ route('admin.trips.create') }}" class="btn btn-primary">
    <i class="bi bi-plus-lg me-1"></i> Add New Trip
</a>
@endsection

@section('content')
<div class="container-fluid py-3">

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            {{ $errors->first() }}
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <h5 class="fw-bold mb-3">Bus Schedule List</h5>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Bus</th>
                            <th>Route</th>
                            <th>Travel Date</th>
                            <th>Departure</th>
                            <th>Arrival</th>
                            <th>Fare</th>
                            <th>Seats</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($trips as $trip)
                            <tr>
                                <td class="fw-semibold">
                                    {{ $trip->bus_name }}
                                </td>

                                <td>
                                    {{ $trip->origin }}
                                    <i class="bi bi-arrow-right"></i>
                                    {{ $trip->destination }}
                                </td>

                                <td>
                                    {{ \Carbon\Carbon::parse($trip->travel_date)->format('M d, Y') }}
                                </td>

                                <td>{{ date('h:i A', strtotime($trip->departure_time)) }}</td>

                                <td>
                                    {{ $trip->arrival_time
                                        ? date('h:i A', strtotime($trip->arrival_time))
                                        : '—' }}
                                </td>

                                <td>₱{{ number_format($trip->fare, 2) }}</td>

                                <td>{{ $trip->total_seats }}</td>

                                <td>
                                    @if($trip->is_active)
                                        <span class="badge bg-success">Active</span>
                                    @else
                                        <span class="badge bg-secondary">Inactive</span>
                                    @endif
                                </td>

                                <td>
                                    <a href="{{ route('admin.trips.edit', $trip->id) }}"
                                       class="btn btn-sm btn-outline-primary">
                                        Edit
                                    </a>

                                    <form action="{{ route('admin.trips.destroy', $trip->id) }}"
                                          method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('Delete this trip?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="btn btn-sm btn-outline-danger">
                                            Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center text-muted py-4">
                                    No bus trips available.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</div>
@endsection
