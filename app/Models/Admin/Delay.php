<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Delay extends Model
{
    use HasFactory;

    use SoftDeletes;

    protected $fillable = [
        'flight_id',
        'delay_id',
        'position',
        'duration',
        'notification_duration',
        'notification_date',
    ];

    public function flight()
    {
        return $this->belongsTo(Flight::class, 'flight_id');
    }
}
