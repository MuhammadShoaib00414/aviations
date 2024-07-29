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
        'departure_airport_id',
        'arrival_airport_id',
        'status',
        'cancellation_reason',
        'std',
        'abn',
        'sta',
        'tdn',
        'scheduled_departure_time',
        'scheduled_arrival_time',
        'aircraft_id',
        'aircraft_type_id',
        'call_sign',
        'gate',
        'gate_dep',
        'hex',
        'created_at',
        'updated_at',
    ];
    protected $casts = [
        'created_at' => 'datetime:Y-m-d H:i:s',
        'updated_at' => 'datetime:Y-m-d H:i:s',
    ];
}
