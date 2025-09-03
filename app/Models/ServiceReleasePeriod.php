<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ServiceReleasePeriod extends Model
{
    use HasFactory;
    protected $fillable = [
        'roster_setting_id',
        'airport_id',
        'sla_id',
        'sla_time',
        'created_at',
        'updated_at'
    ];
}
