<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserLogs extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'ip_address',
        'type',
        'login_date',
        'browser',
        'os',
        'country',
        'expire_at',
    ];
}
