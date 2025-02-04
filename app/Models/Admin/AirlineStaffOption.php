<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AirlineStaffOption extends Model
{
    use HasFactory;
    protected $table = 'airline_staff_option';
    protected $fillable = [
        'id',
        'airline_id',
        'field_name',
        'created_by',
    ];
}
