<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LirCompartment extends Model
{
    use HasFactory;

    protected $table = 'lir_compartments';

    protected $fillable = [
        'lir_id',
        'compartment_no',
        'position',
        'max_weight',
        'uld_code',
        'onload_airport',
        'cargo_type',
        'weight',
        'pieces',
    ];

    protected $casts = [
        'max_weight' => 'decimal:2',
        'weight' => 'decimal:2',
        'pieces' => 'integer',
    ];

    /**
     * Get the LIR message that owns this compartment.
     */
    public function lirMessage(): BelongsTo
    {
        return $this->belongsTo(LirMessage::class, 'lir_id');
    }
}
