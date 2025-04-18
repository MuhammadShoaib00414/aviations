<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UpcomingFlightUpdate extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'last_update',
    ];
}
