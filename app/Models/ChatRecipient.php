<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ChatRecipient extends Model
{
    use HasFactory;
    protected $fillable=[
        'chat_id',
        'recipient_id',
        'is_seen'
    ];
}
