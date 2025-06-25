<?php

namespace App\Models\Admin;

use App\Models\HRM\Employee;
use App\Models\Admin\Airport;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StaffAttendance extends Model
{
    use HasFactory;
    protected $table = 'staff_attendance';

    protected $fillable = [
        'employee_id',
        'station_id',
        'date',
        'time_in',
        'time_out',
        'location',
        'device_registration',
        'device_name',
        'ip_address',
        'status',
        'reason',
        'remarks',
        'longitude',
        'latitude',
        'regionName',
        'cityName',
        'zipCode',
        'used_proxy',
        'created_by',
        'updated_by',
        'created_by_time',
        'updated_by_time',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class, 'employee_id');
    }

    public function station()
    {
        return $this->belongsTo(Airport::class, 'station_id', 'id');
    }
}
