<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\HRM\Leave as LocalLeave;
class ReviewRequired extends Model
{
    use HasFactory;

    protected $table="review_requireds";
    protected $fillable=['user_id','leave_id','level','status_notes','status','employee_id'];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
    public function leave()
    {
        return $this->belongsTo(LocalLeave::class, 'leave_id');
    }
}
