<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AircraftType extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'airline_id',
        'aircraft_type_master_id',
        'iata_name',
        'icao',
        'sub_fleet_id',
        'wide_board',
        'flexi_config',
        'config_a',
        'config_c',
        'config_w',
        'config_y',
        'config_a_details',
        'config_c_details',
        'config_w_details',
        'config_y_details',
        'min_ccm',
        'policy_ccm',
        'min_fcm',
        'policy_fcm',
        'wake_category',
        'details',
        'creation_source',
        'parent',
    ];


    public function airline()
    {
        return $this->belongsTo(Airline::class);
    }

    public function sub_fleet()
    {
        return $this->belongsTo(SubFleet::class);
    }

    public function aircraft()
    {
        return $this->hasMany(Aircraft::class);
    }

    public static function aircraftTypeList()
    {
        return self::pluck('name', 'id')->toArray();
    }
}
