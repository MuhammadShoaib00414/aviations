<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Arr extends Model
{
    use HasFactory;

    protected $table='arr';
    protected $fillable=['lofo','lofo_remarks','start_time','end_time','mhb_ahl','ohd','dpr','flight_id'];
}

