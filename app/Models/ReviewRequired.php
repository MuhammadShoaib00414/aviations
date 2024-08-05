<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReviewRequired extends Model
{
    use HasFactory;

    protected $table="review_requireds";
    protected $fillable=['user_id','leave_id','status_notes'];
}
