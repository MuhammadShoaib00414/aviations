<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FlightDataApiResponse extends Model
{
    use HasFactory;

    protected $table = "flight_data_api_responses";
    
    protected $fillable = [
        'flight_id',
        'flight_info',
        'api_response',
        'call_function',
        'type',
    ];
}
