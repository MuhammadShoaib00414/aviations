<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ImapMsgArchive extends Model
{
    use HasFactory;
    protected $table = "imap_msg_archives";
    protected $fillable = [
        'imap_msg_id',
        'merge_message_id',
        'message_type', 
        'message_no', 
        'message', 
        'subject', 
        'source', 
        'attachment', 
        'received_datetime',
        'is_manual', 
        'im_created_at'
    ];
}
