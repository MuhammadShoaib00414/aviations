<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class FlightStaff extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'flight_id',
        'user_id',
        'staff_roster_id',
        'service_id',
        'service_type',
        'sod_updated_at',
        'sod_updated_by',
        'planned_report_time',
        'planned_release_time',
        'report_time',
        'release_time',
        'reason',
        'created_by',
        'updated_by',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Service Relationship (assuming service_id is a foreign key to the services table)
    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class, 'service_id');
    }

    // Staff Roster Relationship (assuming staff_roster_id is a foreign key to the staff_rosters table)
    public function staffRoster(): BelongsTo
    {
        return $this->belongsTo(StaffRoster::class, 'staff_roster_id');

    }

}
