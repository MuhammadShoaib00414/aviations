<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ImportFlightHistory extends Model
{
    use HasFactory;

    protected $fillable = [
        'import_flight_schedule_id',
        'flight_id',
        'history',
        'status',
        'created_by',
    ];
}
