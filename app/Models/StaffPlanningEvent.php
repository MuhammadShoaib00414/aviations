<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StaffPlanningEvent extends Model
{
    use HasFactory;

    protected $table = 'staff_planning_events';

    protected $fillable = [
        'row',
        'abbr',
        'type',
        'date',
        'airport_id',
        'sla_time_in',
        'sla_time_out',
    ];

    protected $casts = [
        // 'date'         => 'date:Y-m-d',
        'sla_time_in'  => 'datetime',
        'sla_time_out' => 'datetime',
    ];
}
