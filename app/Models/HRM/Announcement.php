<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Announcement extends Model
{
    protected $table =  "hrm_announcements";
    protected $casts = [
        'position_id' => 'array',
        'departments_id' => 'array',
    ];
    protected $fillable = [
        'title',
        'start_date',
        'end_date',
        'branch_id',
        'department_id',
        'description',
        'created_by',
    ];
}
