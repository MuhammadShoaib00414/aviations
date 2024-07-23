<?php

namespace App\Models;

use App\Models\Admin\Airport;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PublicHoliday extends Model
{
    use HasFactory;
    protected  $table  = 'public_holidays';
    protected $fillable = [
       'user_id', 'name', 'abbr', 'station_id', 'date', 'notes',
    ];

    public function airport()
    {
        return $this->belongsTo(Airport::class, 'station_id');
    }
}
