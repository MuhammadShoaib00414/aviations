<?php

namespace App\Models\Admin;

use App\Models\Arr;
use App\Models\FlightPosition;
use App\Models\FlightSectorLdm;
use App\Models\TRC;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FlightSequences extends Model
{
    use HasFactory;

    protected $table = "flight_sequences";

    protected $fillable = [
        'id',
        'flight_id',
        'paired_id',
        'airline_id',
        'flight_date',
        'flight_day',
        'flight_info',
        'scheduled_departure_time',
        'scheduled_arrival_time',
        'arrival_airport_id',
        'departure_airport_id',
        'aircraft_type_id',
        'aircraft_id',
        'column',
        'row',
        'created_at',
        'updated_at'
    ];

    public function pairedFlight()
    {
        return $this->belongsTo(Flight::class, 'paired_id', 'id');
    }
    public function flight()
    {
        return $this->belongsTo(Flight::class, 'flight_id');
    }

    public function flightPosition()
    {
        return $this->hasOne(FlightPosition::class, 'flight_id', 'flight_id');
    }

    public function departureAirport()
    {
        return $this->belongsTo(Airport::class, 'departure_airport_id');
    }

    public function arrivalAirport()
    {
        return $this->belongsTo(Airport::class, 'arrival_airport_id');
    }

    public function aircraft()
    {
        return $this->belongsTo(Aircraft::class, 'aircraft_id');
    }

    public function aircraftType()
    {
        return $this->belongsTo(AircraftType::class, 'aircraft_type_id');
    }

    public function flightNumber()
    {
        return $this->belongsTo(FlightNumber::class, 'flight_number_id');
    }

    public function messages()
    {
        return $this->hasMany(Messages::class, 'flight_id');
    }

    public function ssr()
    {
        return $this->hasOne(SSR::class, 'flight_id');
    }



    public function delay()
    {
        return $this->hasOne(Delay::class, 'flight_id');
    }

    public function arr()
    {
        return $this->hasOne(Arr::class, 'flight_id', 'id');
    }

    public function trcs()
    {
        return $this->hasOne(TRC::class, 'flight_id', 'id');
    }
    public function airline(): BelongsTo
    {
        return $this->belongsTo(Airline::class, 'airline_id');
    }


    public function sector_ldm()
    {
        return $this->hasMany(FlightSectorLdm::class, 'flight_id');
    }
}
