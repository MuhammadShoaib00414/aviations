<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class FixedPermission extends Model
{
    use HasFactory, SoftDeletes;
    protected $table='fixed_permissions';

    protected $fillable = ['name'];  // Make name fillable
}

