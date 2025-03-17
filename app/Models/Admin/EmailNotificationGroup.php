<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Model;
use App\Models\Admin\DelayCode;

class EmailNotificationGroup extends Model
{
    protected $table = 'email_notification_group';

    protected $fillable = [
        'group_name',
        'email_addresses',
        'diverted_flights',
        'auto_created_flights',
        'details',
        'disabled',
        'cc', 
        'bc',
        'email_body', 
        'email_subject',
    ];

    public function delayCodes()
    {
        return $this->hasMany(DelayCode::class, 'email_notification_group', 'id');
    }
}
