<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\Admin\Flight;
use App\Models\Admin\Messages;
use App\Models\CpmMessageDetails;

class CpmParsedMessage extends Model
{
    use HasFactory;
    
    // Specify the table name if it doesn't follow Laravel's pluralization convention
    protected $table = 'cpm_messages';

    // Define the fillable attributes for mass assignment
    protected $fillable = [
        'flight_id',
        'flight_no',
        'day',
        'airport',
        'special_instructions',
    ];


    // Cast attributes to specific data types
   

    // Define the relationship to the CpmSegment model (a parsed message can have many segments)
   

    public function details()
    {
        return $this->hasMany(CpmMessageDetails::class, 'cpm_message_id');
    }

    public function messages()
    {
        return $this->hasMany(Messages::class, 'flight_id');
    }
    public function flight()
    {
        return $this->belongsTo(Flight::class, 'flight_id');
    }

}

