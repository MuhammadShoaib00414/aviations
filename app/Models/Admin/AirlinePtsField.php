<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AirlinePtsField extends Model
{
    use HasFactory;
    protected $table = 'airline_pts_field';
    protected $fillable = [
        'id',
        'airline_id',
        'field_name',
        'created_by',
    ];
}
