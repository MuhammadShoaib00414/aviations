<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LicenseLog extends Model
{
    use HasFactory;
    protected $table = 'license_logs';
    protected $fillable = [
        'date',
        'employee_name',
        'dob',
        'license',
        'attachment',
        'issue_date',
        'expiry_date',
        'type',
        'status',
        'reason',
    ];
}
