<?php

namespace App\Http\Controllers;

use App\Models\LeaveApplication;
use App\Models\LeaveType;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        if ($user->role === 'passenger') {
            return view('passenger.dashboard');
        }

        if ($user->role === 'admin') {
            return view('admin.dashboard', [
                'totalTrips' => DB::table('trips')->count(),
                'totalBookings' => DB::table('bookings')->count(),
                'totalPassengers' => User::where('role', 'passenger')->count(),
                'pendingBookings' => DB::table('bookings')
                    ->where('status', 'pending')
                    ->count(),
                'recentBookings' => DB::table('bookings')
                    ->join('trips', 'bookings.trip_id', '=', 'trips.id')
                    ->select(
                        'bookings.*',
                        'trips.origin',
                        'trips.destination',
                        'trips.travel_date'
                    )
                    ->latest('bookings.created_at')
                    ->limit(5)
                    ->get(),
            ]);
        }

        $applications = LeaveApplication::where('user_id', $user->id);

        return view('dashboard', [
            'stats' => [
                'total' => (clone $applications)->count(),
                'pending' => (clone $applications)->where('status', 'pending')->count(),
                'approved' => (clone $applications)->where('status', 'approved')->count(),
                'rejected' => (clone $applications)->where('status', 'rejected')->count(),
            ],
            'admin' => false,
            'recent' => (clone $applications)
                ->with(['employee', 'leaveType'])
                ->latest()
                ->limit(6)
                ->get(),
            'employees' => null,
            'types' => null,
        ]);
    }
}