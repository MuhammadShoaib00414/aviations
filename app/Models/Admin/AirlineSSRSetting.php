<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AirlineSSRSetting extends Model
{
    use HasFactory;
    protected $table = 'airline_ssr_settings';

    protected $fillable = [
        'airline_id',
        'ssr_value',
    ];

}
