<?php

// LeaveApproval.php
namespace App\Models\HRM;
use App\Models\HRM\Leave as LocalLeave;
use Illuminate\Database\Eloquent\Model;

class LeaveApproval extends Model
{
    protected $fillable = [
        'leave_id',
        'approval_id',
        'status',
        'created_at',
        'updated_at',
    ];

    public function leave()
    {
        return $this->belongsTo(LocalLeave::class);
    }
    public function approver()
    {
        return $this->belongsTo(LocalLeave::class);
    }
}
