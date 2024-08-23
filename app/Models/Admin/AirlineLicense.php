<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AirlineLicense extends Model
{
    use HasFactory;
    protected $table = 'airline_license';

    protected $fillable = [
        'id',
        'license_id',
        'airline_id',
        'service_id',
        'created_by',
        'updated_by',
        'deleted_by',
    ];
}
