<?php

namespace App\Models\HRM;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Model;

class Leave extends Model
{
    use SoftDeletes;

    protected $table = 'hrm_leaves';

    protected $fillable = [
        'employee_id',
        'Leave_type_id',
        'applied_on',
        'start_date',
        'end_date',
        'total_leave_days',
        'leave_reason',
        'remark',
        'status',
        'leave_attachment',
        'created_by',
    ];

public function leaveType()
    {
        return $this->hasOne('App\Models\HRM\LeaveType', 'id', 'leave_type_id');
    }

    public function employees()
    {
        return $this->hasOne('App\Models\Employee', 'id', 'employee_id');
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function approvals()
    {
        return $this->hasMany(LeaveApproval::class);
    }

    public function HRMleaveType()
    {
        return $this->belongsTo('App\Models\HRM\LeaveType', 'leave_type_id', 'id');

    }
}
