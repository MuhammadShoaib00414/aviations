<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Admin\Flight;

class FlightScheduleHistory extends Model
{
    use HasFactory;
    protected $table = 'import_flight_histories';

    public function flight()
    {
        return $this->belongsTo(Flight::class, 'flight_id');
    }
}
