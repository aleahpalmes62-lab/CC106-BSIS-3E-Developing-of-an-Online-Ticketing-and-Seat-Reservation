<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LeaveApplicationController;
use App\Http\Controllers\LeaveReviewController;
use App\Http\Controllers\LeaveTypeController;
use App\Http\Controllers\UserManagementController;
use App\Http\Controllers\TripController;
use App\Http\Controllers\AdminTripController;
use App\Http\Controllers\PassengerTripController;

// Main Page
Route::redirect('/', '/dashboard');

// Login and Registration
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:8,1')
        ->name('login.attempt');

    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->middleware('throttle:5,1')
        ->name('register.store');
});

// Public Trip Search
Route::get('/trips/search', [TripController::class, 'search'])
    ->name('trips.search');

// Authenticated Routes
Route::middleware('auth')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // Passenger Trip Submission
    Route::middleware('role:passenger')->prefix('passenger')->name('passenger.')->group(function () {
        Route::get('/trips/create', [PassengerTripController::class, 'create'])
            ->name('trips.create');

        Route::post('/trips', [PassengerTripController::class, 'store'])
            ->name('trips.store');
    });

    // Employee Routes
    Route::middleware('role:employee')->group(function () {
        Route::resource('applications', LeaveApplicationController::class);
    });

    // Admin Routes
    Route::prefix('admin')
        ->name('admin.')
        ->middleware('role:admin')
        ->group(function () {

            Route::get('reviews', [LeaveReviewController::class, 'index'])
                ->name('reviews.index');

            Route::get('reviews/{application}', [LeaveReviewController::class, 'show'])
                ->name('reviews.show');

            Route::patch('reviews/{application}', [LeaveReviewController::class, 'update'])
                ->name('reviews.update');

            Route::resource('types', LeaveTypeController::class)
                ->except(['show']);

            Route::resource('users', UserManagementController::class)
                ->except(['show']);

            Route::resource('trips', AdminTripController::class)
                ->except(['show']);
        });
});
