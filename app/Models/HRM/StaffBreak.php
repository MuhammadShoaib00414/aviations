<?php

namespace App\Models\HRM;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StaffBreak extends Model
{
    use HasFactory;
    protected $table = 'staff_breaks';
    protected $fillable = [
        'id',
        'roster_service_employee_id ',
        'date',
        'from',
        'to',
        'created_by',
        'updated_by',
        'created_at',
        'updated_at	',
        'employee_id',

    ];
}
