<?php

namespace App\Models\HRM;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Roster extends Model
{
    use HasFactory;
    protected $table = 'rosters';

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
        return $this->hasMany(RosterService::class);
    }
}

