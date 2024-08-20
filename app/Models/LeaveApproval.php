<?php

// LeaveApproval.php
namespace App\Models;
use App\Models\HRM\Leave as LocalLeave;
use Illuminate\Database\Eloquent\Model;

class LeaveApproval extends Model
{
    protected $fillable = [
        'leave_id',
        'leave_approved_by',
        'final_approver',
        'leave_override',
        'level',
        'status',
        'created_at',
        'updated_at',
    ];

    public function leave()
    {
        return $this->belongsTo(LocalLeave::class);
    }
}
