<?php

namespace App\Models\HRM;

use App\Models\Admin\Sla;
use App\Models\Admin\Flight;
use App\Models\Admin\AirlineSlaService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class RosterServiceClient extends Model
{
    use HasFactory;
    use SoftDeletes;
    protected $table = 'roster_service_employee';
    protected $dates = ['deleted_at'];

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
        'condition_id',
        'sla_id',
        'airline_id',
        'flight_id',
        'department_id',
        'airport_id',
        'roster_type_id',
        'created_at',
        'shift_id',
        'updated_at'
    ];

    public function servicesairline()
    {
        return $this->belongsTo(AirlineSlaService::class,'sla_id', 'id');
    }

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





    public function sla()
    {
        return $this->belongsTo(Service::class, 'sla_id');
    }

    
    public function service()
    {
        return $this->belongsTo(RosterService::class, 'roster_service_id');
    }
    
    public function getEmployee()
    {
        return $this->belongsTo(Employee::class, 'employee_id', 'id');
    }

    public function shift()
    {
        return $this->belongsTo(Shift::class, 'shift_id');
    }

    public function airline()
    {
        return $this->belongsTo(Airline::class, 'airline_id');
    }

    public function empService()
    {
        return $this->belongsTo(Service::class, 'sla_id', 'id');
    }
    public function empflight()
    {
        return $this->belongsTo(Flight::class, 'flight_id', 'id');
    }
    public function empCondition()
    {
        return $this->belongsTo(Condition::class, 'condition_id', 'id');
    }
}
