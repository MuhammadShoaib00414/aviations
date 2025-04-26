<?php

namespace App\Models\HRM;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Admin\Airport;
use App\Models\AirportTerminal;
use App\Models\User;

class Roster extends Model
{
    use HasFactory;
    protected $table = 'rosters';

    protected $fillable = [
        'airport_id',
        'airline_id', // Stored as JSON
        'from',
        'to',
        'max_hours',
        'min_hours',
        'min_res_time',
        'airport_license',
        'airline_license',
        'type',
        'status',
        'created_at',
        'updated_at',
        'flight_type',
        'published_on',
        'created_by',
        'published_by'
    ];


    public function rosterServices()
    {
        return $this->hasMany(RosterService::class, 'roster_id', 'id');
    }

    /**
     * Get the airport associated with the roster.
     */
    public function airport()
    {
        return $this->belongsTo(Airport::class, 'airport_id', 'id');
    }
    
    public function airportTerminals()
    {
        return $this->hasMany(AirportTerminal::class,'airport_id', 'id');
    }

    /**
     * Get the airline associated with the roster.
     */
    public function airline()
    {
        return $this->belongsTo(Airline::class, 'airline_id', 'id');
    }
    
    /**
     * Get the user who created the roster.
     */
    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }
    
    /**
     * Get the user who published the roster.
     */
    public function publishedBy()
    {
        return $this->belongsTo(User::class, 'published_by', 'id');
    }
}

