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
        'break_type',
        'flight_group',
        'reporting_time_variance',
        'start_of_duty_time',
        'release_time_variance',
        'release_start_of_duty_time',
        'created_at',
        'updated_at'
    ];

    public function gracePeriods()
    {
        return $this->hasMany(ServiceGracePeriod::class, 'roster_setting_id', 'id');
    }

    public function releasePeriods()
    {
        return $this->hasMany(ServiceReleasePeriod::class, 'roster_setting_id', 'id');
    }
}
