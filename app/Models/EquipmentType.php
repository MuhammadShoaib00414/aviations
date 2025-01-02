<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EquipmentType extends Model
{
    use HasFactory;
    protected $fillable = [
        'name',
        'created_by',
        'created_date',
        'updated_by',
        'updated_date'
    ];
}
