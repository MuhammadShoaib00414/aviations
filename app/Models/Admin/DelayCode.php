<?php

namespace App\Models\Admin;

use App\Models\Admin\Airline;
use App\Models\Admin\EmailNotificationGroup;
use App\Models\Admin\DelayCodeGroup;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Mail\DelayNotificationMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;



class DelayCode extends Model
{
    use SoftDeletes;

    protected $table = 'delay_code';

    protected $fillable = [
        'flight_delay_id',
        'delay_code_group_id',
        'group_local',
        'airline',
        'delay_type',
        'numeric_code',
        'alpha_code',
        'group_type',
        'email_notification_group',
        'description',
        'description_local',
        'explanation',
        'explanation_local',
    ];

    protected $dates = ['deleted_at'];

    // Send Email Notification
    protected static function booted()
    {
        static::created(function ($delayCode) {
            // Fetch the email notification group
            $notificationGroup = $delayCode->emailNotificationGroup;


            if ($notificationGroup && !$notificationGroup->disabled) {
                // Send email to all addresses in the email notification group
                $emails = explode(',', $notificationGroup->email_addresses); // Assuming email_addresses is a comma-separated string
                foreach ($emails as $email) {
                    // Send email asynchronously
                    Mail::to(trim($email))->queue(new DelayNotificationMail($delayCode));
                }
            }
        });
    }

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
