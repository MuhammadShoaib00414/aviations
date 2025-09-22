<?php

namespace App\Models\Admin;

use App\Models\Admin\Sla;
use App\Models\AirlineSetting;
use App\Models\AirlineOtpSetting;
use App\Models\Admin\Aircraft;
use App\Models\Admin\AircraftType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Airline extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'airline';

    protected $fillable = [
        'id',
        'unique_id',
        'name',
        'alias',
        'iata',
        'icao',
        'flag_mvt_ldm',
        'callsign',
        'country_id',
        'operator',
        'handling_airline',
        'delay_tolerance',
        'picture',
        'thumb',
        'founded',
        'commenced',
        'operating_bases',
        'hubs',
        'secondary_hubs',
        'ffp',
        'fleet_size',
        'destinations',
        'slogan',
        'parent_company',
        'headquarters',
        'key_people',
        'employees',
        'website',
        'focus_cities',
        'alliance',
        'subsidiaries',
        'active',
        'created_ip',
        'updated_ip',
        'created_by',
        'updated_by',
        'mobile_logo',
    ];
    protected $dates = ['deleted_at']; // Ensure 'deleted_at' is treated as a date

    public function otpSettings()
    {
        return $this->hasMany(AirlineOtpSetting::class);
    }
    public function getFullNameAttribute()
    {
        return "{$this->iata} | {$this->icao} | {$this->name}";
    }
    public function airlineHandlingAirports()
    {
        return $this->hasMany(ClientAirportAirlineMapping::class, 'airline_id');
    }

    public function airlineSlas()
    {
        return $this->hasMany(Sla::class, 'airline_id');
    }

    public function sla()
    {
        return $this->hasMany(Sla::class, 'airline_id');
    }

    public function country()
    {
        return $this->belongsTo(Country::class, 'country_id');
    }

    public static function getAirlineList()
    {
        return self::pluck('name', 'id')->toArray();
    }

    public function aircraftTypes()
    {
        return $this->hasMany(AircraftType::class);
    }

    public function aircraft()
    {
        return $this->hasMany(Aircraft::class);
    }

    public function airline()
    {
        return $this->belongsTo(Airport::class, 'airport_id');
    }

    public function generals()
    {
        return $this->hasMany(General::class, 'airline_id');
    }

    public function flightSchedule()
    {
        return $this->hasMany(FlightSchedule::class);
    }

    public function delayCodes()
    {
        return $this->hasMany(DelayCode::class);
    }

    public function flights()
    {
        return $this->hasMany(Flight::class);
    }

    public function airport()
    {
        return $this->belongsTo(Airport::class, 'airport_id'); // Adjust foreign key if necessary
    }


    public function folders()
    {
        return $this->hasMany(LibraryClosure::class, 'airline_id');
    }

    public function subfolders()
    {
        return $this->hasMany(LibraryClosure::class, 'parent_id', 'id');
    }

    public function setting()
    {
        return $this->hasOne(AirlineSetting::class);
    }

    public function clientAirportMappings()
    {
        return $this->hasMany(ClientAirportAirlineMapping::class, 'airline_id', 'id');
    }
}
