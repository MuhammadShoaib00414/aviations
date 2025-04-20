<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class UserDevice extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'user_id',
        'device_fingerprint',
        'device_approved',
        'device_name',
        'device_type',
        'requested_at',
        'approved_at',
        'rejected_at',
        'status',
        'approved_by',
        'device_status',
        'platform',
        'platform_version',
        'simplified_platform',
        'browser',
        'browser_version',
        'is_mobile',
        'is_tablet',
        'is_desktop'

    ];
    protected $casts = [
        'approved_at' => 'datetime',
        'requested_at' => 'datetime',
        'rejected_at' => 'datetime',
    ];
    public function approver()
{
    return $this->belongsTo(User::class, 'approved_by');
}
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
