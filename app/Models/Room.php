<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Room extends Model
{
    protected $fillable = ['name', 'description', 'type', 'capacity', 'price_per_hour'];

    public function bookings() { return $this->hasMany(Booking::class); }
}