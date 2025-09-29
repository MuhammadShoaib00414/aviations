<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CpmMessageDetails extends Model
{
    use HasFactory;
    protected $table = 'cpm_message_details';
    protected $fillable = [
        'cpm_message_id',
        'position',
        'uld',
        'destination',
        'weight',
        'compartment',
        'status',
        'remarks',
        'is_bulk',
    ];

    public function message()
    {
        return $this->belongsTo(CpmParsedMessage::class, 'cpm_message_id');
    }


}
