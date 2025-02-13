<?php

namespace App\Models;

use App\Models\HRM\Airline;
use App\Models\HRM\Airport;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class AirlineContact extends Model
{
    use HasFactory;
    protected $table = 'airline_contacts';

    protected $fillable = [
        'name_department', 
        'phone_no', 
        'email', 
        'airport_id', 
        'sita', 
        'airline_id', 
        'department', 
    ];
    public function airline()
    {
        return $this->belongsTo(Airline::class, 'airline_id');
    }
    public function airport()
    {
        return $this->belongsTo(Airport::class, 'airport_id');
    }
}
