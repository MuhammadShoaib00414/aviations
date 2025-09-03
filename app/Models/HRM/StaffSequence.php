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
        'loop_count',
        'flight_id',
        'flight_no',
        'is_break',
        'total_gap_minutes',
        'working_hours',
        'is_info',
        'is_initial_grace',
        'is_end_grace',
        'is_travel',
        'is_published',
        'terminal_name',
        'department_id',
        'total_hours',
        'airport_id',
        'roster_type_id',
        'shift_id',
        'user_id',
        'user_ip',
        'is_active',
        'created_at',
        'updated_at'
    ];

    public function shift()
    {
        return $this->belongsTo(Shift::class);
    }
    
    public function slaService()
    {
        return $this->belongsTo(AirlineSlaService::class, 'sla_id');
    }

    public function airlineSla()
    {
        return $this->belongsTo(Sla::class, 'sla_id');
    }

    public function flight()
    {
        return $this->belongsTo(Flight::class, 'flight_id');
    }
}
