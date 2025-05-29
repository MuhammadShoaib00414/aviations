<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserActivity extends Model
{
    use HasFactory;

    protected $fillable = [
        'module_id',
        'user_id',
        'action',
        'created_value',
        'updated_value',
        'time',
        'service_name',
    ];
}
