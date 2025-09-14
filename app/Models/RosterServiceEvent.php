<?php

namespace App\Models;

use App\Models\HRM\Roster;
use App\Models\HRM\RosterService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class RosterServiceEvent extends Model
{
    use HasFactory;

    protected $table = 'roster_service_events';

    protected $fillable = [
        'roster_id',
        'roster_service_id',
        'employee_id',
        'abbr',
        'airport_id',
        'type',
        'terminal_name',
        'time_in',
        'time_out',
        'sla_time_in',
        'sla_time_out',
    ];

    protected $casts = [
        'time_in' => 'datetime',
        'time_out' => 'datetime',
        'sla_time_in' => 'datetime',
        'sla_time_out' => 'datetime',
    ];

    public function roster()
    {
        return $this->belongsTo(Roster::class, 'roster_id');
    }

    public function rosterService()
    {
        return $this->belongsTo(RosterService::class, 'roster_service_id');
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class, 'employee_id');
    }
}
