<?php

namespace App\Models\HRM;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmployeeNotAvailability extends Model
{
    use HasFactory;

    protected $table = 'hrm_employee_not_availability'; // Custom table name
    protected $fillable = [
        'employee_id',
        'from',
        'to',
        'days',
        'to_date_time',
        'from_date_time',
        'time_index',

    ];
}
