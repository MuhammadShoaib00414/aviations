<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Fhr extends Model
{
    use HasFactory;
    protected $table="fhr";

    protected $fillable = ['invol_denied_boarding', 'other', 'ramp', 'checkin_issue','safety','delay_explanation','missed_artsg','flight_id'];
}
