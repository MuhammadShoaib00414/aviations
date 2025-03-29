<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CpmMessageDetails extends Model
{
    use HasFactory;
    protected $table = 'cpm_message_details';
    protected $fillable = [
        'cpm_messages_id',
        'container_code',
        'flight_reference_code',
        'container_number',
        'destination_code',
        'weight',
        'uld_type',
        'serial_number',
        'ailine_code',
        'special_handling_code',

    ];

    public function cpm()
    {
        return $this->belongsTo(CpmParsedMessage::class, 'cpm_parsed_message_id');
    }


}
