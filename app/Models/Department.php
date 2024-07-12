<?php

namespace App\Models;

use App\Models\HRM\Employee;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
    use SoftDeletes;
    protected $table = 'departments';
    protected $fillable = [
        'name', 'library', 'sub_department', 'position'
    ];

    public function branch()
    {
        return $this->hasOne('App\Models\Branch', 'id', 'branch_id');
    }

    public function subDepartments()
    {
        return $this->hasMany(SubDepartment::class);
    }
    public function employees()
    {
        return $this->hasMany(Employee::class, 'department_id');
    }
}
