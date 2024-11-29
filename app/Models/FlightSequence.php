<?php

namespace App\Models;

use App\Models\Admin\Flight;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FlightSequence extends Model
{
    use HasFactory;

    protected $table='flight_sequences';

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
    // public function pairedFlight()
    // {
    //     return $this->belongsTo(Flight::class, 'paired_id', 'id');
    // }
    public function pairedFlight()
{
    return $this->belongsTo(Flight::class, 'paired_id');
}
}
