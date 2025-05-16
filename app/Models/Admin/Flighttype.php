<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Flighttype extends Model
{
    public $table = "flight_types";
    protected $fillable = [
        'id',
       'name',
       'code',
       'description',
       'application',
       'content',
       'created_by',
       'created_by_time',
       'updated_by',
       'updated_by_time',

    ];

    public function flighttype()
    {
        return $this->belongsTone(FlightNumber::class,'flight_type_id');
    }

}
