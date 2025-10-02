<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\Admin\FlightNumber;
use App\Models\Admin\Airport;
use App\Models\Admin\Aircraft;
use App\Models\Admin\AircraftType;
use App\Models\TempFlightSchedule;

class ImportFlightScheduleDetail extends Model
{
    use HasFactory,SoftDeletes;

    protected $table="import_flight_schedule_details";

    protected $fillable = [
        'import_flight_schedule_id',
        'airline_id',
        'flight_number_id',
        'from_date',
        'to_date',
        'schedule_days',
        'origin_airport_id',
        'departure_time',
        'destination_airport_id',
        'arrival_time',
        'aircraft_type_id',
        'aircraft_id',
        'cfg_c',
        'cfg_f',
        'cfg_w',
        'cfg_y',
        'notes',
        'total_flights',
        'status',
        'updated_by_id',
        'deleted_at'
    ];

    public function Flight(): BelongsTo
    {
        return $this->belongsTo(FlightNumber::class, 'flight_number_id');
    }

    public function FlightNumber(): BelongsTo
    {
        return $this->belongsTo(FlightNumber::class, 'flight_number_id')->select('id','flight_info','departure_airport_id','arrival_airport_id');
    }

    public function Origin(): BelongsTo
    {
        return $this->belongsTo(Airport::class, 'origin_airport_id')->select(['id', 'iata_code','iata_code','tz_database_time_zone']);
    }

    public function Destination(): BelongsTo
    {
        return $this->belongsTo(Airport::class, 'destination_airport_id')->select(['id', 'iata_code','iata_code','tz_database_time_zone']);
    }

    public function aircraft()
    {
        return $this->belongsTo(Aircraft::class, 'aircraft_id');
    }

    public function AircraftType()
    {
        return $this->belongsTo(AircraftType::class, 'aircraft_type_id');
    }

    public function TempFlightSchedules(): HasMany
    {
        return $this->hasMany(TempFlightSchedule::class, 'import_flight_schedule_detail_id');
    }

    public function UpdatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by_id')->select(['id', 'name']);
    }
}
