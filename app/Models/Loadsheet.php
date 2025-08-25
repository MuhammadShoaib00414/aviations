<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Loadsheet extends Model
{
    use HasFactory;

    protected $fillable = [
        'message_id',
        'flight_id',
        'from',
        'to',
        'flight',
        'a_c_reg',
        'ac_type',
        'version',
        'crew',
        'flight_date',
        'time',
        'file_type',
        'edno',
        'prepared_by',
        'checked_by',
        'approved_by',
        'captains_name',
        'trip_fuel',
        'take_off_fuel',
        'taxi_fuel',
        'total_traffic_load',
        'dry_operating_weight',
        'landing_togw',
        'zero_fuel_weight_actual',
        'zero_fuel_weight_max',
        'take_off_weight_actual',
        'take_off_weight_max',
        'landing_weight_actual',
        'landing_weight_max',
        'load_in_compartments',
        'compartment_1',
        'compartment_2',
        'compartment_3',
        'compartment_4',
        'compartment_5',
        'compartment_0',
        'passenger_cabin_bag',
        'male',
        'female',
        'male_cabin_bag',
        'total_passengers',
        'extra',
        'jmp',
        'zone_seat_a',
        'zone_seat_b',
        'zone_seat_c',
        'zone_seat_d',
        'bi',
        'doi',
        'dli',
        'lizfw',
        'macdlw',
        'maczfw',
        'litow',
        'mactow',
        'lilaw',
        'maclaw',
        'zfmac_1',
        'zfmac_2',
        'zfmac_3',
        'tomac_1',
        'tomac_2',
        'tomac_3',
        'ldmac_1',
        'ldmac_2',
        'smlaa_underload_before_lmc',
        'smlaa_taxi_fuel',
        'smlaa_taxi_wgt',
        'smlaa_max',
        'smlaa_pax',
        'smlaa_jmp',
        'smlaa_crw',
        'smlaa_pad',
        'smlaa_si_dow',
        'smlaa_doi',
        'smlaa_dlw',
        'smlaa_dli',
        'smlaa_macdl',
        'smlaa_ath_potable_water',
        'smlaa_pantry_code',
        'smlaa_pantry_effect_1',
        'smlaa_pantry_effect_2',
        'smlaa_crew_code',
        'smlaa_ath_c',
        'smlaa_m',
        'smlaa_b',
        'smlaa_o',
        'smlaa_t',
        'smlaa_pax_weights_used_m',
        'smlaa_pax_weights_used_f',
        'smlaa_pax_weights_used_c',
        'smlaa_pax_weights_used',
        'smlaa_average_bags_weights_used',
        'smlaa_ioannis_1',
        'smlaa_ioannis_2',
        'smlaa_ioannis_3',
        'smlaa_notoc',
        'smlaa_saleable_configuration_1',
        'smlaa_saleable_configuration_2',
        'smlaa_fuel_density',
        'notoc',
        'zfw_limit_index',
        'zfw_limit_value',
        'tow_limit_index',
        'tow_limit_value',
        'raw_message',
        'processed_at',
        'processing_errors',
    ];

    protected $casts = [
        'flight_date' => 'date',
        'time' => 'datetime',
        'processed_at' => 'datetime',
        'bi' => 'decimal:2',
        'doi' => 'decimal:2',
        'dli' => 'decimal:2',
        'lizfw' => 'decimal:2',
        'macdlw' => 'decimal:2',
        'maczfw' => 'decimal:2',
        'litow' => 'decimal:2',
        'mactow' => 'decimal:2',
        'lilaw' => 'decimal:2',
        'maclaw' => 'decimal:2',
        'zfmac_1' => 'decimal:2',
        'zfmac_2' => 'decimal:2',
        'zfmac_3' => 'decimal:2',
        'tomac_1' => 'decimal:2',
        'tomac_2' => 'decimal:2',
        'tomac_3' => 'decimal:2',
        'ldmac_1' => 'decimal:2',
        'ldmac_2' => 'decimal:2',
        'smlaa_doi' => 'decimal:2',
        'smlaa_dli' => 'decimal:2',
        'smlaa_macdl' => 'decimal:2',
        'smlaa_pantry_effect_1' => 'decimal:2',
        'smlaa_pantry_effect_2' => 'decimal:2',
        'smlaa_average_bags_weights_used' => 'decimal:2',
        'smlaa_fuel_density' => 'decimal:2',
        'zfw_limit_index' => 'decimal:2',
        'zfw_limit_value' => 'decimal:2',
        'tow_limit_index' => 'decimal:2',
        'tow_limit_value' => 'decimal:2',
    ];

    /**
     * Get the message that this loadsheet was parsed from.
     */
    public function message(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Admin\Messages::class, 'message_id');
    }

    /**
     * Get the flight associated with this loadsheet.
     */
    public function flight(): BelongsTo
    {
        return $this->belongsTo(Flight::class, 'flight_id');
    }

    /**
     * Scope to get only processed loadsheets.
     */
    public function scopeProcessed($query)
    {
        return $query->whereNotNull('processed_at');
    }

    /**
     * Scope to get only unprocessed loadsheets.
     */
    public function scopeUnprocessed($query)
    {
        return $query->whereNull('processed_at');
    }

    /**
     * Scope to get loadsheets with errors.
     */
    public function scopeWithErrors($query)
    {
        return $query->whereNotNull('processing_errors');
    }

    /**
     * Check if the loadsheet has been processed.
     */
    public function isProcessed(): bool
    {
        return !is_null($this->processed_at);
    }

    /**
     * Check if the loadsheet has processing errors.
     */
    public function hasErrors(): bool
    {
        return !is_null($this->processing_errors);
    }

    /**
     * Mark the loadsheet as processed.
     */
    public function markAsProcessed(): void
    {
        $this->update(['processed_at' => now()]);
    }

    /**
     * Add a processing error.
     */
    public function addProcessingError(string $error): void
    {
        $errors = $this->processing_errors ? json_decode($this->processing_errors, true) : [];
        $errors[] = [
            'error' => $error,
            'timestamp' => now()->toISOString()
        ];
        $this->update(['processing_errors' => json_encode($errors)]);
    }
}
