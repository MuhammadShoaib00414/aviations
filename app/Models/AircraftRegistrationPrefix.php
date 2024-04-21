<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AircraftRegistrationPrefix extends Model
{
    use HasFactory;

    protected $table = 'aircraft_registration_prefix';
    protected $fillable = ['prefix', 'country_id'];
}
