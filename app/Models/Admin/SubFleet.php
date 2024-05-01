<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SubFleet extends Model
{
    use HasFactory,SoftDeletes;

    protected $table="sub_fleets";

    protected $fillable = [
        'airline_id',
        'name',
        'created_by',
        'updated_by',
    ];
}
