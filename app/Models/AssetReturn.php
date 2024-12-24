<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AssetReturn extends Model
{
    use HasFactory;

    protected $fillable = [
        'asset_id',
        'employee_return_to',
        'returned_from',
        'attachment',
        'department_return_to',
        'position_return_to',
        'return_date',
        'reason_of_return',
    ];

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
    
    public function departmentReturnTo()
    {
        return $this->belongsTo(Department::class, 'department_return_to'); // Links to departments table
    }
    
    public function positionReturnTo()
    {
        return $this->belongsTo(Position::class, 'position_return_to'); // Links to positions table
    }
    
}
