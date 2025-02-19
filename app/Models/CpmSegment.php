<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CpmSegment extends Model
{
    use HasFactory;

    // Specify the table name if it doesn't follow Laravel's pluralization convention
    protected $table = 'cpm_segments';

    // Define the fillable attributes for mass assignment
    protected $fillable = [
        'cpm_parsed_message_id',
        'code',
        'route',
        'number',
        'type',
        'extra',
    ];

    // Define the relationship to the CpmParsedMessage model (a segment belongs to a parsed message)
    public function parsedMessage()
    {
        return $this->belongsTo(CpmParsedMessage::class, 'cpm_parsed_message_id');
    }
}
