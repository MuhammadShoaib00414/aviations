<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UCMMessage extends Model
{
    use HasFactory;
    protected $table = 'ucm_messages';

    protected $fillable = ['flight_id','flight_number', 
    'flight_date',
    'flight_code',
    'airport_name',
    'flight_name'

    ];

    public function uldMovements()
    {
        return $this->hasMany(UCMUldMovement::class, 'ucm_id');
    }
}
