<?php

namespace App\Models\HRM;

use Illuminate\Database\Eloquent\Model;

class LeaveType extends Model
{
    protected $table = 'hrm_leave_types';

    protected $fillable = [
        'title',
        'days',
        'created_by',
    ];

   
}
