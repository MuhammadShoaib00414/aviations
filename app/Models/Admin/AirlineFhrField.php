<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AirlineFhrField extends Model
{
    use HasFactory;

    protected $fillable = [
        'id',
        'airline_id',
        'field_name',
        'created_by',
    ];
}
