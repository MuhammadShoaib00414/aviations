<?php

namespace App\Models\HRM;

use App\Models\Admin\Sla;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Admin\Flight;
use App\Models\Admin\AirlineSlaService;

class StaffSequence extends Model
{
    use HasFactory;
    protected $table = 'staff_sequences';
    protected $fillable = [
        'id',
        'date',
        'employee_id',
        'row',
        'shift_id',
        'sla_time_in',
        'sla_time_out',
        'remark',
        'dep_service',
        'arr_service',
        'turn_around_service',
        'last_modified_by_id',
        'condition_id',
        'sla_id',
        'airline_id',
        'flight_id',
        'flight_no',
        'is_break',
        'is_travel',
        'is_published',
        'is_training',
        'is_duplicate',
        'terminal_name',
        'department_id',
        'airport_id',
        'roster_type_id',
        'loop_count',
        'shift_name',
        'shift_type',
        'user_id',
        'user_ip',
        'is_active',
        'created_at',
        'updated_at'
    ];

    // public function shift()
    // {
    //     return $this->belongsTo(Shift::class);
    // }
    
    public function slaService()
    {
        return $this->belongsTo(AirlineSlaService::class, 'sla_id');
    }

    public function airlineSla()
    {
        return $this->belongsTo(Sla::class, 'sla_id');
    }

     public function employee()
    {
        return $this->belongsTo(Employee::class, 'employee_id');
    }

    public function flight()
    {
        return $this->belongsTo(Flight::class, 'flight_id');
    }
}
