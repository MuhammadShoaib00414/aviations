<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CKIN extends Model
{
    use HasFactory;
    protected $table = 'flight_comm_ckin';

    protected  $fillable=['flight_id'];
}
