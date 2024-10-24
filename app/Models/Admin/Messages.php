<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Messages extends Model
{
    use HasFactory;

    protected $fillable = [
        'merge_message_id',
        'flight_id',
        'message_type',
        'message_id',
        'message',
        'is_arrival',
        'subject',
        'source',
        'received_datetime',
        'comment',
    ];

    public function flight()
    {
        return $this->belongsTo(Flight::class, 'flight_id')
            ->select(['id', 'flight_info']);
    }

    public function mergeMessage()
    {
        return $this->belongsTo(Messages::class, 'merge_message_id');
    }
}
