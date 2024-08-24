<?php

namespace App\Models\HRM;

use Illuminate\Database\Eloquent\Model;


class Branch extends Model
{
    protected $table = 'hrm_branches';

    protected $fillable = [
        'name','created_by'
    ];


}
