<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AirportTerminal extends Model
{
    use HasFactory;

    protected $fillable=[
        'airport_id',
        'terminal_name',
        'status',
        'created_by_id'
    ];
}
