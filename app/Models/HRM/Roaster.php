<?php

namespace App\Models\HRM;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Roaster extends Model
{
    use HasFactory;
    protected $table = 'roasters';

    protected $fillable = [
        'airport_id',
        'airline_id', // Stored as JSON
        'from',
        'to',
        'created_at',
        'updated_at'
    ];
    public function services()
    {
        return $this->hasMany(RoasterService::class);
    }
}

