<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\AirlineAirportTerminal;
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

    public function airlineAirportTerminals()
    {
        return $this->hasMany(AirlineAirportTerminal::class, 'client_airport_airline_mapping_id');
    }
        public function airlineAirportTerminalsshow()
    {
        return $this->hasMany(AirlineAirportTerminal::class, 'id');
    }
    public function airline()
    {
        return $this->belongsTo(Airline::class, 'airline_id', 'id');
    }

    public function airport()
    {
        return $this->belongsTo(Airport::class, 'airport_id', 'id');
    }

}
