<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ClientConfiguration extends Model
{
    use HasFactory;
    protected $fillable = [
        'name',
        'logo_path',
        'country_name',
        'country_code',
        'country_name',
        'leave_type',
        'attendance_proxy',
        'location_required',
        'ip_require',
        'bid_start_date',
        'bid_end_date'
    ];
}
