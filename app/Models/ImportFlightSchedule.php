<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\Admin\Airline;

class ImportFlightSchedule extends Model
{
    use HasFactory,SoftDeletes;
    
    protected $table="import_flight_schedules";

    protected $fillable = [
        'airline_id',
        'flight_number_id',
        'template_name',
        'time_zone',
        'from_date',
        'to_date',
        'file_type',
        'remove_airport_id',
        'total_flights',
        'file_path',
        'status',
        'created_by_id',
        'updated_by_id',
        'ip_address'
    ];

    public function Airline(): BelongsTo
    {
        return $this->belongsTo(Airline::class, 'airline_id')->select(['id', 'name','iata','icao','picture']);
    }

    public function CreatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by_id')->select(['id', 'name']);
    }

    public function UpdatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by_id')->select(['id', 'name']);
    }

    public function importFlightScheduleDetails(): HasMany
    {
        return $this->hasMany(ImportFlightScheduleDetail::class, 'import_flight_schedule_id', 'id');
    }

    public function totalFlights(): int
    {
        return $this->importFlightScheduleDetails()->sum('total_flights');
    }

    // public function TotalFlights(): HasOne
    // {
    //     return $this->hasOne(ImportFlightScheduleDetail::class, 'import_flight_schedule_id','id')->sum('total_flights');
    // }
}
