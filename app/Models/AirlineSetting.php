<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AirlineSetting extends Model
{
    use HasFactory;

    protected $table = 'airlines_settings';

    protected $fillable = ['keywords'];
}
