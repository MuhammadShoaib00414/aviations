<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TerminalDistance extends Model
{
    use HasFactory;
    
    protected $fillable = ['airport_id', 'terminal_from', 'terminal_to', 'distance'];

}
