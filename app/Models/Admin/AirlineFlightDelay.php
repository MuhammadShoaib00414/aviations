<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AirlineFlightDelay extends Model
{
    use HasFactory;

    protected $table = 'airline_flight_delays';

    protected $fillable = [
        'id',
        'airline_id',
        'flight_id',
        'delay_type',
        'delay_code',
        'delay_date',
        'created_by',
        'updated_by',
    ];
}
