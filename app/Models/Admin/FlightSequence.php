<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FlightSequence extends Model
{
    use HasFactory;

    protected $table="flight_sequences";

    protected $fillable = [
        'paired_id',
        'airline_id',
        'flight_id',
        'flight_date',
        'flight_day',
        'flight_info',
        'scheduled_departure_time',
        'scheduled_arrival_time',
        'arrival_airport_id',
        'departure_airport_id',
        'flight_datetime',
        'aircraft_type_id',
        'aircraft_id',
        'row',
        'column'
    ];
}
