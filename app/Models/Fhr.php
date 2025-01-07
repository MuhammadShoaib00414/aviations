<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Fhr extends Model
{
    use HasFactory;
    protected $table="fhr";

    protected $fillable = ['flight_id','name','value'];
}
