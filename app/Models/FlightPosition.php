<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FlightPosition extends Model
{
    use HasFactory;
    protected $table = 'flight_positions';

    protected $fillable = [
        'flight_id',
        'lat',
        'long',
        'last_updated_date',
        'hex_id',
        'callsign',
        'registration',
        'type',
        'squawk',
        'altitude',
        'speed',
        'vertical_rate',
        'distance',
        'track',
        'messages',
        'seen',
        'rssi',
        'source',
        'mil',
        'wind_direction',
        'wind_speed',
    ];

}