<?php

namespace App\Models;

use App\Models\Admin\Airport;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PublicHoliday extends Model
{
    use HasFactory;
    use SoftDeletes;
    protected  $table  = 'public_holidays';
    protected $fillable = [
       'user_id', 'name', 'abbr', 'station_id', 'date', 'notes','deleted_at',
    ];

    public function airport()
    {
        return $this->belongsTo(Airport::class, 'station_id');
    }
}
