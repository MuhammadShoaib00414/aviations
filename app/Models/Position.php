<?php

namespace App\Models;
use App\Models\HRM\Employee;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Position extends Model
{
    // use HasFactory;
    use SoftDeletes;
    protected $fillable = [
        'name','report_to','alternate_report_to' ,'department_id', 'type', 'is_head',
        // Add any other fields here that you want to allow mass assignment for
    ];
    public function department()
    {
        return $this->belongsTo(Department::class);
    }
    public function employees()
    {
        return $this->hasMany(Employee::class, 'designation_id');
    }
    public function reportsToPosition()
    {
        return $this->belongsTo(Position::class, 'report_to', 'name');
    }

    public function alternateReportsToPosition()
    {
        return $this->belongsTo(Position::class, 'alternate_report_to', 'name');
    }

}
