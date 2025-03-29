<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CRFFlight extends Model
{
    use HasFactory;

    protected $table = 'crf_flights';
    protected $fillable = ['flight_code', 'flight_id'];
}
