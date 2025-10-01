<?php

namespace App\Models;

use App\Models\HRM\Employee;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmployeeOffDay extends Model
{
    use HasFactory;

    protected $table = 'employee_off_days';

    protected $fillable = [
        'employee_id',
        'off_days',
        'priority'
    ];

    // Automatically cast `off_days` to and from an array
    protected $casts = [
        'off_days' => 'array',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
}
