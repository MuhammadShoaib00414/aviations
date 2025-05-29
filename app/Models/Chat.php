<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
class Chat extends Model
{
    use HasFactory;

    protected $fillable=['flight_id','message','sender_id','attachment','type','file_name','other','message_from','json_chat','created_at'];
    /**
     * Get the user that owns the Chat
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'sender_id', 'id');
    }
}
