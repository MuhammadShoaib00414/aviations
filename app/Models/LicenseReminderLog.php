<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LicenseReminderLog extends Model
{
    use HasFactory;
     protected $fillable = [
        'employee_id',
        'license_id',
        'expiry_date',
    ];
}
