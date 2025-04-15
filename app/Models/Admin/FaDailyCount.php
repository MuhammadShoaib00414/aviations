<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FaDailyCount extends Model
{
    use HasFactory;

    protected $fillable = [
        'api_key',
        'count_date',
        'total_count',
    ];
}
