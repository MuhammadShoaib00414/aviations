<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AirlineSlaServiceConfig extends Model
{
    use HasFactory;

    protected $table = 'airline_sla_service_configs';

    protected $fillable = [
        'airline_sla_service_id',
        'aircraft_type_id',
        'body_type',
        'passengers',
        'staff_required',
        'staff_minimum',
        'type',
        'created_by_id'
    ];

    public function aircraftType()
    {
        return $this->belongsTo(AircraftType::class, 'aircraft_type_id');
    }
}
