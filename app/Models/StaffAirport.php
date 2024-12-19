<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StaffAirport extends Model
{
    use HasFactory;

    protected $table = 'staff_airport';

    protected $fillable = [
        'user_id',
        'airport_id',
    ];

    /**
     * Relationship with User (staff).
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Relationship with Airport.
     */
    public function airport()
    {
        return $this->belongsTo(Airport::class, 'airport_id');
    }
}
