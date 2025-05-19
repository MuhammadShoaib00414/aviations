<?php

namespace App\Models;

use App\Models\Admin\Airline;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class AirlineOtpSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'airline_id',
        'otp_data',
        'airport_id',
        'call_sign',
        'call_sign_operator',
    ];
    
    protected $casts = [
        'airport_id' => 'array',
        'otp_data' => 'boolean',
        'call_sign_operator' => 'boolean',
    ];

    public function airline()
    {
        return $this->belongsTo(Airline::class);
    }
}
