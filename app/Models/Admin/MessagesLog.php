<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MessagesLog extends Model
{
    use HasFactory;

    protected $table = 'messages_log';

    protected $casts = [
        'atd'               => 'datetime',
        'ata'               => 'datetime',
        'flight_datetime'   => 'datetime',
        'created_at'        => 'datetime',
        'updated_at'        => 'datetime'
    ];

    protected $fillable = [
        'flight_id',
        'message_id',
        'flight_info',
        'atd',
        'ata',
        'comment',
        'flight_datetime',
        'created_at',
        'updated_at'
    ];
}
