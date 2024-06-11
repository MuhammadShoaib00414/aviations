<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ClientAirportAirlineMapping extends Model
{
    use HasFactory;
    protected $table = 'client_airport_airline_mapping';
    protected $fillable = [
        'airport_id',
        'airline_id',
        'client_id',
        'created_by',
        'created_on',
        'updated_by',
        'updated_on',
        'created_ip',
        'updated_ip'
    ];

}
