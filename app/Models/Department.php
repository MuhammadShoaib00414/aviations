<?php

namespace App\Models;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
    use SoftDeletes;
    protected $table = 'departments';
    protected $fillable = [
         'name', 'library', 'sub_department','position'
    ];

    public function branch(){
        return $this->hasOne('App\Models\Branch','id','branch_id');
    }

    public function subDepartments()
    {
        return $this->hasMany(SubDepartment::class);
    }
}
