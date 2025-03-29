<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EquipmentHours extends Model
{
    use HasFactory;
    protected $table = 'equipment_hours';
    protected $fillable = [
        'equipment_id',
        'location',
        'operating_hours',
        'mileage',
        'fuel_consumption',
    ];
}
