<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmployeeAvailability extends Model
{
    use HasFactory;

    protected $table = 'employee_availability';
    protected $guarded = [];
    protected $dates = ['date'];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
}
