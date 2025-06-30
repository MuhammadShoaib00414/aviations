<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\User;

class Aircraft extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'aircraft';

    protected $fillable = [
        'prefix_id',
        'name',
        'iata_code',
        'icao_code',
        'airline_id',
        'mvt_name',
        'hex_code',
        'aircraft_type_id',
        'engine_id',
        'wide_board',
        'flexi_config',
        'delivery_date',
        'email_recipients',
        'stop_emails',
        'aisles',
        'noise_category',
        'decks',
        'cargo_compartments',
        'cargo_volume',
        'hourly_fuel_consumption',
        'msn',
        'line_number',
        'first_flight',
        'airframe_status',
        'min_fcm',
        'min_ccm',
        'config_a',
        'config_c',
        'config_w',
        'config_y',
        'config_a_details',
        'config_c_details',
        'config_w_details',
        'config_y_details',
        'order',
        'description',
        'created_by',
        'updated_by',
        'date_registered',
        'is_update'
    ];

    protected $dates = ['deleted_at'];

    public function airline()
    {
        return $this->belongsTo(Airline::class, 'airline_id');
    }

    public function aircraft()
    {
        return $this->belongsTo(Airport::class, 'airport_id');
    }


    public function aircraftType()
    {
        return $this->belongsTo(AircraftType::class);
    }

    public function aircraft_type()
    {
        return $this->belongsTo(AircraftType::class, 'aircraft_type_id');
    }

    public function engine()
    {
        return $this->belongsTo(Engine::class, 'engine_id');
    }

    public function createdByUser()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updatedByUser()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function flightSchedules()
    {
        return $this->hasMany(FlightSchedule::class);
    }
}
