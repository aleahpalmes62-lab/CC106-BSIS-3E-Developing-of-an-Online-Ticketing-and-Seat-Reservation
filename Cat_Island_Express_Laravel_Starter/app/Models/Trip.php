<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Trip extends Model
{
    protected $fillable = ['route', 'departure_date', 'departure_time', 'bus_name', 'capacity', 'status'];

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }
}
