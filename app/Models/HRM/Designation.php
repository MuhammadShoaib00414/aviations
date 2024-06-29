<?php

namespace App\Models\HRM;

use Illuminate\Database\Eloquent\Model;

class Designation extends Model
{
    protected $table = 'hrm_designations';

    protected $fillable = [
        'department_id','name','created_by', 'second_approvel', 'third_approvel', 'fourth_approvel'
    ];

    public function department(){
        return $this->hasOne('App\Models\Department','id','department_id');
    }
}
