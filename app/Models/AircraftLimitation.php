<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AircraftLimitation extends Model
{
    use HasFactory;

    protected $table = 'aircraft_limitation';

    protected $fillable = [
        'flight_id',
        'limitation',

    ];
}
