<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Occ extends Model
{
    use HasFactory;

    protected $table="occ";
    protected $fillable=["date","airline","airport","type_departure_arrival","broadcast_message" ,"flight_id"];
}
