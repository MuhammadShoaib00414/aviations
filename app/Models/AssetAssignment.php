<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AssetAssignment extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'asset_id',
        'attachmentD',
        'department_id',
        'position_id',
        'staff_id',
        'attachmentE',
        'employee_id',
        'emp_department_id',
        'emp_position_id',
        'assigning_date',
        'review_date',
        'usage_purpose',
        'assigned_by',
        'is_assigned',
    ];
    public function empdepdartment()
    {
        return $this->belongsTo(Department::class, 'emp_department_id'); // Links to hrm_employees as staff
    }   
    
     public function emppostion()
    {
        return $this->belongsTo(Position::class, 'emp_position_id'); // Links to hrm_employees as staff
    }

    public function assignedBy()
    {
        return $this->belongsTo(User::class, 'assigned_by');
    }
    
    public function asset()
    {
        return $this->belongsTo(Asset::class);
    }

    public function staff()
    {
        return $this->belongsTo(Employee::class, 'staff_id'); // Links to hrm_employees as staff
    }
    
    public function employee()
    {
        return $this->belongsTo(Employee::class, 'employee_id'); // Links to hrm_employees as employee
    }
    
    public function department()
    {
        return $this->belongsTo(Department::class, 'department_id'); // Links to departments table
    }
    
    public function position()
    {
        return $this->belongsTo(Position::class, 'position_id'); // Links to positions table
    }
    
}
