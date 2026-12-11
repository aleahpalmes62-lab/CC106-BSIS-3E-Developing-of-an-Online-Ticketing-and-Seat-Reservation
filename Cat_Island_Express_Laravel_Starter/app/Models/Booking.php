<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Booking extends Model
{
    protected $fillable = ['trip_id', 'passenger_name', 'passenger_email', 'seat_number', 'reference', 'status'];

    public function trip(): BelongsTo
    {
        return $this->belongsTo(Trip::class);
    }
}
