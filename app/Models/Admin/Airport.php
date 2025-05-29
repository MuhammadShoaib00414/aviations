<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Admin\Sla;
use App\Models\AirportTerminal;
use App\Models\HRm\Roster;

class Airport extends Model
{
    use HasFactory;

    protected $fillable = [
        'openflight_id',
        'ident',
        'airport_type_id',
        'name',
        'city',
        'country_id',
        'region_id',
        'icao_code',
        'iata_code',
        'local_code',
        'latitude',
        'longitude',
        'elevation_ft',
        'timezone',
        'dst',
        'timezone_id',
        'tz_database_time_zone',
        'continent',
        'municipality',
        'scheduled_service',
        'operated',
        'handling_airport',
        'diversion_airport',
        'flight_watch',
        'mhb',
        'email_recipients',
        'email_hub',
        'stop_emails',
        'created_by',
        'updated_by',
        'created_ip',
        'updated_ip',
    ];
    public function clientMappings()
    {
        return $this->hasMany(ClientAirportAirlineMapping::class, 'airport_id');
    }

    public function sla()
    {
        return $this->hasOne(Sla::class, 'airport_id');
    }
    public function airportType()
    {
        return $this->belongsTo(AirportType::class, 'airport_type_id');
    }

    public function country()
    {
        return $this->belongsTo(Country::class, 'country_id');
    }

    public function region()
    {
        return $this->belongsTo(Region::class, 'region_id');
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updatedBy()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function departureAirport()
    {
        return $this->hasMany(FlightSchedule::class, 'departure_airport_id');
    }

    public function airportTerminals()
    {
        return $this->hasMany(AirportTerminal::class, 'airport_id');
    }

    public function arrivalAirport()
    {
        return $this->hasMany(FlightSchedule::class, 'arrival_airport_id');
    }

    public function aircraft()
    {
        return $this->hasMany(Aircraft::class);
    }

    public function airport()
    {
        return $this->hasMany(Airline::class, 'airport_id');
    }

    public function rosters()
    {
        return $this->hasMany(Roster::class, 'airport_id', 'id');
    }
}
