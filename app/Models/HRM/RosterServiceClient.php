<?php

namespace App\Models\HRM;

use App\Models\Sla;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RosterServiceClient extends Model
{
    use HasFactory;
    protected $table = 'roster_service_employee';
    protected $fillable = [
        'roster_id',
        'roster_service_id',
        'employee_id',
        'date',
        'user_id',
        'user_ip',
        'time_in',
        'time_out',
        'is_active',
        'actual_time_in',
        'actual_time_out',
        'remark',
        'sla_time_in',
        'sla_time_out',
        'dep_service',
        'arr_service',
        'turn_around_service',
        'last_modified_by_id',
        'created_at',
        'updated_at'
    ];

    public function roasterService()
    {
        return $this->belongsTo(RosterService::class);
    }

    public function roaster()
    {
        return $this->belongsTo(Roster::class);
    }
    public function roster()
    {
        return $this->belongsTo(Roster::class);
    }

    /**
     * Get the roster service that owns the roster service employee.
     */
    public function rosterService()
    {
        return $this->belongsTo(RosterService::class, 'roster_service_id', 'id');
    }

    /**
     * Get the employee associated with the roster service employee.
     */
    public function employee()
    {
        return $this->belongsTo(Employee::class, 'employee_id', 'user_id');
    }
    public function airport()
    {
        return $this->belongsTo(Airport::class, 'airport_id', 'id');
    }


    public function service()
    {
        return $this->belongsTo(RosterService::class, 'roster_service_id');
    }


}
