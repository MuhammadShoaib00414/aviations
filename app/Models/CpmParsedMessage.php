<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CpmParsedMessage extends Model
{
    use HasFactory;

    // Specify the table name if it doesn't follow Laravel's pluralization convention
    protected $table = 'cpm_messages';

    // Define the fillable attributes for mass assignment
    protected $fillable = [
        'flight_id',
        'flight_number',
        'departure_code',
        'arrival_code',
        'flight_date',
    ];

    // Cast attributes to specific data types
   

    // Define the relationship to the CpmSegment model (a parsed message can have many segments)
    public function segments()
    {
        return $this->hasMany(CpmSegment::class, 'cpm_parsed_message_id');
    }
}
