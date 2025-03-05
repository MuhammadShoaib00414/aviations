<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MessageTun extends Model
{
    use HasFactory;

    protected $table = "airline_sla";
    
    protected $fillable = [
        'id',
        'file_path'
    ];
}
