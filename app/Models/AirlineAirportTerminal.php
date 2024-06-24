<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AirlineAirportTerminal extends Model
{
    use HasFactory;

    protected $fillable=[
        'client_airport_airline_mapping_id',
        'airport_terminal_id',
    ];
}
