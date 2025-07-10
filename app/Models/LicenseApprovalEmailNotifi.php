<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class LicenseApprovalEmailNotifi extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'type',
        'email_addresses',
        'reminder_period',
        'daily_reminder',
        'disabled',
        'notes',
        'email_subject',
        'cc',
        'bcc',
        'email_body',
        'created_by',
        'updated_by'
    ];

    protected $casts = [
        'daily_reminder' => 'boolean',
        'disabled' => 'boolean',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (Auth::check()) {
                $model->created_by = Auth::user()->name;
                $model->created_by_time = now();
            }
        });

        static::updating(function ($model) {
            if (Auth::check()) {
                $model->updated_by = Auth::user()->name;
                $model->updated_by_time = now();

            }
        });
    }
    
    // Get reminder period text
    public function getReminderPeriodTextAttribute()
    {
        return $this->reminder_period . ' Days';
    }
}
