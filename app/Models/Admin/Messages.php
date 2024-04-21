<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Messages extends Model
{
    use HasFactory;

    protected $fillable = [
        'flight_id',
        'message_type',
        'message_id',
        'message',
        'is_arrival',
        'subject',
        'source',
        'received_datetime',
    ];

    public function flight()
    {
        return $this->belongsTo(Flight::class, 'flight_id')
            ->select(['id', 'flight_info']);
    }
}
