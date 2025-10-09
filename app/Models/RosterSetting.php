<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RosterSetting extends Model
{
    use HasFactory;
    protected $table = 'roster_setting';
    protected $fillable = [
        'airport_id',
        'allowed_gap',
        'break_time',
        'minimum_duty_hours',
        'maximum_duty_hours',
        'allowed_overlapping',
        'allowed_overlapping_minutes',
        'exclude_services',
        'single_line_services',
        'assigned_services',
        'shift_department',
        'shift_employee',
        'min_duty_before_break',
        'break_type',
        'flight_group',
        'reporting_type',
        'reporting_minutes',
        'reporting_slas',
        'release_type',
        'release_minutes',
        'release_slas',
        'department_type',
        'airline_type',
        'terminal_setting',
        'department_shifts',
        'hidden_positions',
        'exempt_positions',
        'created_at',
        'updated_at'
    ];
}
