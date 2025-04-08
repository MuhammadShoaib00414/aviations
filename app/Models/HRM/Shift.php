<?php

namespace App\Models\HRM;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Shift extends Model
{
    use HasFactory;
    use SoftDeletes;
    protected $fillable = [
        'shift_name',
        'shift_type',
        'status',
        'start_time',
        'end_time',
        'user_name',
        'deleted_at',
    ];
}
