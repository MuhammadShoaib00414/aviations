<?php

namespace App\Models;
use App\Models\HRM\Employee;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Permission\Models\Role;

class Position extends Model
{
    // use HasFactory;
    use SoftDeletes;
    protected $fillable = [
        'name','color','report_to','alternate_report_to','cross_reporting' ,'department_id', 'type', 'is_head' , 'role_id','parent_id'
        // Add any other fields here that you want to allow mass assignment for
    ];

    public function children()
    {
        return $this->hasMany(Position::class, 'parent_id')->with('children','employees','employee');
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }
    public function employees()
    {
        return $this->hasMany(Employee::class, 'designation_id');
    }

    public function employee()
    {
        return $this->hasOne(Employee::class, 'designation_id');
    }

    public function reportsToPosition()
    {
        return $this->belongsTo(Position::class, 'report_to', 'name');
    }

    public function alternateReportsToPosition()
    {
        return $this->belongsTo(Position::class, 'alternate_report_to', 'name');
    }
    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    // public function employees() {
    //     return $this->hasMany(Employee::class);
    // }

    public function user() {
        return $this->belongsTo(User::class);
    }
}
