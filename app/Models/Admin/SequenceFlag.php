<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SequenceFlag extends Model
{
    use HasFactory;

    protected $fillable = [
        'sequence_flag',
    ];
}
