<?php

namespace App\Models\HRM;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class LeaveType extends Model
{
    use SoftDeletes;

    protected $table = 'hrm_leave_types';

    protected $fillable = [
        'title',
        'days',
        'color',
        'created_by',
        'deleted_at'
    ];

   
}
