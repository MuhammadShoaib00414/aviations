<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AutoScheduleLog extends Model
{
    use HasFactory;
    protected $fillable = [
        'created_by',
        'schedule',
        'project_create_id',
        'project_update_id',
        'response',
    ];
}
