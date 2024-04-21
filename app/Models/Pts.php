<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pts extends Model
{
    use HasFactory;

    protected $table="pts";
    protected $fillable = [
        'utc_or_local',
        'jetway_steps',
        'jetway_on',
        'back_steps_used',
        'first_pax_off',
        'last_pax_off',
        'clearners_on_board',
        'clearners_off_board',
        'fueling_start',
        'fueling_completed',
        'gate_open',
        'crew_at_gate',
        'boarding_start_time',
        'pre_boarding_started',
        'first_pax_boarding_at_gate',
        'last_pax_boarding_at_gate',
        'first_pax_on_board',
        'last_pax_on_board',
        'accepted_pax',
        'first_bag_loaded',
        'last_bag_loaded',
        'gate_bags_collects_by_loading_team',
        'bag_search_started',
        'bag_search_finished',
        'loadsheet_on_board',
        'all_doors_closed',
        'jetway_steps_off',
        'tug_connected',
        'final_walk_around',
        'pilot_headset',
        'ready_to_go',
        'pushback',
        'cabin_bags_at_checkin',
        'cabin_bags_at_gate',
        'all_doors_and_panels_are_closed',
        'ckin_open',
        'ckin_closed',
        'mhb_ahl',
        'mhb_ohd',
        'mhb_dhr',
        'flight_id',
    ];
    public function setUtcOrLocalAttribute($value)
    {
        // Set the value to 1 if UTC, 0 if local
        $this->attributes['utc_or_local'] = ($value === 'utc') ? 1 : 0;
    }
}
