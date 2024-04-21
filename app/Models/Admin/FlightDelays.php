<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FlightDelays extends Model
{
    use HasFactory;

    protected $fillable = [
        'id',
        'flight_id',
        'delay_type',
        'delay_code',
        'delay_date',
        'created_at',
        'updated_at',
    ];
}
