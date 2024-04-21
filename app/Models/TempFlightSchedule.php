<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\Admin\FlightNumber;

class TempFlightSchedule extends Model
{
    use HasFactory,SoftDeletes;

    protected $table="temp_flight_schedules";

    protected $fillable = [
        'import_flight_schedule_detail_id',
        'flight_number_id',
        'airline_id',
        'aircraft_type_id',
        'aircraft_id',
        'flight_datetime',
        'origin_airport_id',
        'departure_date',
        'departure_time',
        'destination_airport_id',
        'arrival_date',
        'arrival_time',
        'status',
        'updated_by_id'
    ];

    public function flightNumber(): BelongsTo
    {
        return $this->belongsTo(FlightNumber::class, 'flight_number_id');
    }
}
