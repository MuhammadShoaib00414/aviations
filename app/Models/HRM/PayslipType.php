<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PayslipType extends Model
{
    protected $table = 'hrm_genrate_payslip_options';

    protected $fillable = [
        'name',
        'created_by',
    ];
}
