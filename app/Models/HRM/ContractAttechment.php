<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ContractAttechment extends Model
{
    protected $table = 'hrm_contract_attechments';
    protected $fillable = [
        'contract_id',
        'user_id',
        'files',
    ];
}
