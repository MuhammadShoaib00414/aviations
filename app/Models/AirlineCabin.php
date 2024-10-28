<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AirlineCabin extends Model
{
    use HasFactory;

    protected $table = 'airline_cabins';

    protected $fillable = [
        'airline_setting_id',
        'cabin_type',
        'category',
        'symbol'
    ];

    public function airlineSetting()
    {
        return $this->belongsTo(AirlineSetting::class, 'airline_setting_id');
    }
}
