<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class company_dayoff_settings extends Model
{
    use HasFactory;
    protected $table = 'company_dayoff_settings';

    protected $fillable = [
        'off_mode',
        'min_work_days',
        'max_work_days',
        'min_off_days',
        'max_off_days',
        'off_cycle_enabled',
        'off_cycle_pattern',
        'off_cycle_start',
        'weekend_mandatory',
        'merge_to_weekend',
        'weekend_days',
        'preferred_off_allowed',
        'streak_consider_leave',
        'respect_holidays',
        'use_planning_before_publish',
        'allow_manual_swap',
        'default_status',
    ];

    protected $casts = [
        'off_cycle_enabled' => 'boolean',
        'weekend_mandatory' => 'boolean',
        'merge_to_weekend' => 'boolean',
        'preferred_off_allowed' => 'boolean',
        'streak_consider_leave' => 'boolean',
        'respect_holidays' => 'boolean',
        'use_planning_before_publish' => 'boolean',
        'allow_manual_swap' => 'boolean',
        'off_cycle_pattern' => 'array',
        'weekend_days' => 'array',
    ];

    public static function getSettings()
    {
//        dd('here');
//        return static::query()->firstOrFail();
        return static::query()->first();
    }
};
// namespace App\Models;

// use Illuminate\Database\Eloquent\Model;

// class SystemSetting extends Model
// {
//     protected $table = 'company_dayoff_settings';
//     protected $guarded = [];

//     /**
//      * Always return the single row of system settings.
//      */
//     public static function getSettings()
//     {
//         return static::query()->firstOrFail();
//     }
// }
