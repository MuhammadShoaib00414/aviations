<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmployeeServiceTransection extends Model
{
    use HasFactory;
    use HasFactory;

    protected $table = 'employee_service_transections';

    protected $fillable = [
        'employee_id',
        'date',
        'is_off',
        'is_leave',
        'is_not_available',
        'is_partially_available',
        'partially_not_available',
    ];

    protected $casts = [
        'partially_not_available' => 'array',
    ];
}
