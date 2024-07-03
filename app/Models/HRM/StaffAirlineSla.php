<?php

namespace App\Models\HRM;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StaffAirlineSla extends Model
{
    use HasFactory;
    protected $table = 'staff_airline_slas';

    protected $fillable = ['staff_id', 'service_id', 'airline_id', 'airport_id'];
}
