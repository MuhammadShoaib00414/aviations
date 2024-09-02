<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\HRM\Leave as LocalLeave;
class LeaveLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'leave_id',
        'status',
        'status_notes',
        'level',
        'remark',
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
    public function leave()
    {
        return $this->belongsTo(LocalLeave::class, 'leave_id');
    }
}
