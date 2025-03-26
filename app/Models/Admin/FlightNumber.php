<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class FlightNumber extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'flight_number',
        'flight_info',
        'flight_type_id',
        'airline_id',
        'flight_sector_id',
        'flight_route_id',
        'departure_airport_id',
        'arrival_airport_id',
        'flight_datetime',
        'std',
        'sta',
        'paired_id',
        'call_sign',
        'hex',
        'bound',
        'cs',
        'duration',
        'distance',
        'is_valid',
        'created_by',
        'updated_by',
    ];

    public function departureAirport()
    {
        return $this->belongsTo(Airport::class, 'departure_airport_id');
    }

    public function arrivalAirport()
    {
        return $this->belongsTo(Airport::class, 'arrival_airport_id');
    }

    public function airline()
    {
        return $this->belongsTo(Airline::class, 'airline_id');
    }
    public function flightType()
    {
        return $this->belongsTo(Flighttype::class,'flight_type_id');
    }

    public function flights()
    {
        return $this->hasMany(Flight::class, 'master_id');
    }
}

