<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class FlightDelays extends Model
{
    use HasFactory, softDeletes;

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
