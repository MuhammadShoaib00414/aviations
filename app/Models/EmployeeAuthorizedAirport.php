<?php

namespace App\Models;

use App\Models\Admin\Airport;
use App\Models\HRM\Employee;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmployeeAuthorizedAirport extends Model
{
    use HasFactory;

    protected $fillable = ['employee_id', 'airport_id', 'created_at', 'updated_at'];


    public function employee()
    {
        return $this->belongsTo(Employee::class, 'employee_id', 'id');
    }

    public function airport()
    {
        return $this->belongsTo(Airport::class, 'airport_id', 'id');
    }
}
