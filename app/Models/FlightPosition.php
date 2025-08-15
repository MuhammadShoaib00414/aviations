<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FlightPosition extends Model
{
    use HasFactory;

    protected $fillable = [
        'flight_id',
        'fr24_id',
        'label',
        'type',
        'match',
        'lat',
        'lon',
        'schd_from',
        'schd_to',
        'ac_type',
        'route',
        'logo',
        'reg',
        'callsign',
        'flight',
        'operator',
        'operator_id',
        'track',
        'globe_groundspeed',
        'globe_baro_altitude',
        'globe_wgs84_altitude',
        'globe_vert_rate',
        'globe_track',
        'globe_position',
        'globe_distance',
        'globe_scraped_at',
        'last_updated_date',
    ];

    protected $casts = [
        'lat' => 'float',
        'lon' => 'float',
        'track' => 'float',
        'operator_id' => 'integer',
        'last_updated_date' => 'datetime',
    ];
}