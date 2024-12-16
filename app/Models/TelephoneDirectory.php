<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TelephoneDirectory extends Model
{
    use HasFactory;

    protected $table = 'telephone_directory';

    protected $fillable = ['name', 'location', 'department', 'phone', 'email', 'type'];
}

