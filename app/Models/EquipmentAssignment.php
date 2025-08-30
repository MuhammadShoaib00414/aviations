<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EquipmentAssignment extends Model
{
    use HasFactory;
    protected $table = 'equipment_assignments';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'accountability',
        'acc_attachment',
        'acc_department',
        'acc_position',
        'acc_staff',
        'assign_staff',
        'equipment_id',
        'asset_location',
        'asset_location_id',
        'attachment',
        'department_id',
        'position_id',
        'employee_id',
        'assignment_date',
    ];

    /**
     * Get the equipment associated with the assignment.
     */
    public function equipment()
    {
        return $this->belongsTo(Equipment::class);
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
