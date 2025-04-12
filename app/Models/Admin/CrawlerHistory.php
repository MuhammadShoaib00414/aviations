<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CrawlerHistory extends Model
{
    use HasFactory;

    protected $table = 'crawler_history';
    protected $fillable = [
        'id',
        'flight_id',
        'old_departure_airport_id',
        'departure_airport_id',
        'old_arrival_airport_id',
        'arrival_airport_id',
        'old_status',
        'status',
        'old_cancellation_reason',
        'cancellation_reason',
        'old_std',
        'std',
        'old_abn',
        'abn',
        'old_sta',
        'sta',
        'old_tdn',
        'tdn',
        'atd',
        'old_atd',
        'ata',
        'old_ata',
        'etd',
        'old_etd',
        'eta',
        'old_eta',
        'old_scheduled_departure_time',
        'scheduled_departure_time',
        'old_scheduled_arrival_time',
        'scheduled_arrival_time',
        'old_aircraft_id',
        'aircraft_id',
        'old_aircraft_type_id',
        'aircraft_type_id',
        'old_call_sign',
        'call_sign',
        'old_gate',
        'gate',
        'old_gate_dep',
        'gate_dep',
        'old_hex',
        'hex',
        'function_name',
        'created_at',
        'updated_at',
    ];
    protected $casts = [
        'created_at' => 'datetime:Y-m-d H:i:s',
        'updated_at' => 'datetime:Y-m-d H:i:s',
    ];
}
