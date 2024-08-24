<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContractType extends Model
{
    protected $table = 'hrm_contract_types';

    protected $fillable = [
        'name',
        'created_by',
    ];
}
