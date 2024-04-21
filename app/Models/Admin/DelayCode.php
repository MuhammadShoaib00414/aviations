<?php

namespace App\Models\Admin;

use App\Models\Admin\Airline;
use App\Models\Admin\emailNotificationGroup;
use App\Models\Admin\DelayCodeGroup;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class DelayCode extends Model
{
    use SoftDeletes;
    
    protected $table = 'delay_code';
    
    protected $fillable = [
        'delay_code_group_id',
        'group_local',
        'airline',
        'numeric_code',
        'alpha_code',
        'email_notification_group',
        'description',
        'description_local',
        'explanation',
        'explanation_local',
    ];

    protected $dates = ['deleted_at'];

    public function delayCodeGroup()
    {
        return $this->belongsTo(DelayCodeGroup::class, 'delay_code_group_id');
    }
    
    public function airline()
    {
        return $this->belongsTo(Airline::class);
    }

    public function emailNotificationGroup()
    {
        return $this->belongsTo(EmailNotificationGroup::class, 'email_notification_group');
    }
    
}
