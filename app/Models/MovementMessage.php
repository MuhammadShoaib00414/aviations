<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MovementMessage extends Model
{
    use HasFactory;

   
    protected $fillable = [
    'message_type',
    'flight_code',
    'movement_type',
    'location',
    'time',
    'emails',
    'flight_id',
    'flight_number',
    'flight_date',
    'aircraft_reg',
    'station',
    'arrival_time',
    'departure_time',
    'estimated_arrival',
    'arrival_airport',
    'delay_code',
    'delay_time',
    'passenger_count',
    'special_instructions',
    'emails', 'flight_id'
];
}
