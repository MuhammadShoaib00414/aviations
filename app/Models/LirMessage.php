<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LirMessage extends Model
{
    use HasFactory;

    protected $table = 'lir_messages';

    protected $fillable = [
        'flight_id',
        'from',
        'to',
        'flight_no',
        'aircraft_reg',
        'aircraft_type',
        'date',
        'time',
        'cargo',
        'mail',
        'courier',
        'military',
        'baggage',
        'business_class',
        'premium_economy',
        'economy_class',
        'dangerous_goods',
        'special_instructions',
        'prepared_by',
        'phone',
        'licence',
    ];

    protected $casts = [
        'date' => 'date',
        'time' => 'datetime',
        'cargo' => 'integer',
        'mail' => 'integer',
        'courier' => 'integer',
        'military' => 'integer',
        'baggage' => 'integer',
        'business_class' => 'integer',
        'premium_economy' => 'integer',
        'economy_class' => 'integer',
        'dangerous_goods' => 'boolean',
    ];

    /**
     * Get the compartments for this LIR message.
     */
    public function compartments(): HasMany
    {
        return $this->hasMany(LirCompartment::class, 'lir_id');
    }

    /**
     * Get the flight associated with this LIR message.
     */
    public function flight()
    {
        return $this->belongsTo(Flight::class, 'flight_no', 'flight_info');
    }
}
