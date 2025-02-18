<?php

namespace App\Models;

use App\Models\Admin\Airline;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class EmailNotificationFhr extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'airline_id',
        'fra_emails',
        'ham_emails',
        'dus_emails',
        'muc_emails',
        'str_emails',
        'atd_minutes',
        'disabled',
        'notes',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'disabled' => 'boolean',
        'atd_minutes' => 'integer',
    ];

    /**
     * Get the airline that owns the FHR.
     */
    public function airline(): BelongsTo
    {
        return $this->belongsTo(Airline::class);
    }

    /**
     * Get the user who created the FHR.
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get the user who last updated the FHR.
     */
    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
