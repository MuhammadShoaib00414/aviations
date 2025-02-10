<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OtherOperator extends Model
{
    use HasFactory;
    protected $table = 'other_operators';
    protected $fillable = [
        'name',
        'iata',
        'icao',
        'created_by',
        'updated_by',
    ];
}
