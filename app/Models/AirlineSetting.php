<?php

namespace App\Models;

use App\Models\Admin\Airline;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AirlineSetting extends Model
{
    use HasFactory;

    protected $table = 'airlines_settings';

    protected $fillable = [
        'airline_id', 
        'description',
        'delay_tol',
        'flight_numbers',
        'delay_codes',
        'airport_id',
        'flight_auto_created_by',
        'airline_operations_type',
        'weight',
        'distance',
        'pressure',
        'capacity',
        'mass',
        'length',
        'time'

    ];

    public function airline()
    {
        return $this->belongsTo(Airline::class, 'airline_id');

    }
    public function cabins()
{
    return $this->hasMany(AirlineCabin::class, 'airline_setting_id');
}

}
