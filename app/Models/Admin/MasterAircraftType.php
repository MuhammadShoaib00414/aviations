<?php


namespace App\Models\Admin;


use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MasterAircraftType extends Model
{
    use SoftDeletes;

    protected $table = 'aircraft_type_master';

    protected $fillable = [
        'name',
        'iata',
        'icao',
        'config_a',
        'config_c',
        'config_w',
        'config_y',
        'min_ccm',
        'policy_ccm',
        'min_fcm',
        'policy_fcm',
    ];
}