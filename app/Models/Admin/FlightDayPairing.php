<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FlightDayPairing extends Model
{
    use HasFactory;

    protected $table = "flight_day_pairings";
    
    protected $fillable = [
        'flight_id',
        'pairing_flight_id',
        'pairing_date',
        'created_by_id',
        'type',
    ];
}
