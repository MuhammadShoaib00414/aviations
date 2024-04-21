<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FlightSchedule extends Model
{
    use HasFactory;

    protected $fillable = [
        'flight_id',
        'aircraft_id',
        'airline_id',
        'departure_airport_id',
        'arrival_airport_id',
        'flight_number_id',
        'flight_datetime',
        'scheduled_departure_time',
        'scheduled_arrival_time',
        'status',
        'gate',
        'remarks',
        'additional_info',
    ];

    protected $cast = [
        'additional_info' => 'json',
        ];


    public function flight(): BelongsTo
    {
        return $this->belongsTo(Flight::class, 'flight_id', 'id');
    }

    public function aircraft(): BelongsTo
    {
        return $this->belongsTo(Aircraft::class, 'aircraft_id');
    }

    public function departureAirport(): BelongsTo
    {
        return $this->belongsTo(Airport::class, 'departure_airport_id');
    }

    public function arrivalAirport(): BelongsTo
    {
        return $this->belongsTo(Airport::class, 'arrival_airport_id');
    }

    public function flightNumber(): BelongsTo
    {
        return $this->belongsTo(FlightNumber::class, 'flight_number_id');
    }

    public function airline(): BelongsTo
    {
        return $this->belongsTo(Airline::class, 'airline_id');
    }
}
