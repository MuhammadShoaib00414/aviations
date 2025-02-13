<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StaffAttendance extends Model
{
    use HasFactory;
    protected $table = 'staff_attendance';

    protected $fillable = [
        'employee_id',
        'date',
        'time_in',
        'time_out',
        'location',
        'device_registration',
        'device_name',
        'ip_address',
        'status',
        'created_by',
        'updated_by',
    ];
}
