<?php

namespace App\Models\Admin;

use App\Models\Catering;
use App\Models\ZoneSeating;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\Arr;
use App\Models\TRC;
use App\Models\FlightSectorLdm;
use App\Models\CpmParsedMessage;
use App\Models\ChatSsr;
use App\Models\flight_comm;
use App\Models\HRM\Employee;
use App\Models\Chat;
use App\Models\FlightSequence;
use App\Models\User;
use App\Models\HRM\Roster;
use App\Models\HRM\RosterService;
use App\Models\Pts;
use App\Models\CKIN;

class Flight extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'temp_flight_schedule_id',
        'master_id',
        'flight_type_id',
        'flight_info',
        'flight_identifier',
        'flight_number_id',
        'flight_day',
        'ldm',
        'pnl',
        'edited_by_email',
        'created_by_email',
        'airline_id',
        'aircraft_id',
        'aircraft_type_id',
        'departure_airport_id',
        'arrival_airport_id',
        'scheduled_arrival_time',
        'pr_sta',
        'sta_offset',
        'scheduled_departure_time',
        'pr_std',
        'std_offset',
        'flight_datetime',
        'handling_flight_datetime',
        'departure_date',
        'std',
        'ptd',
        'etd',
        'atd',
        'update_atd',
        'abn',
        'etot',
        'arrival_date',
        'sta',
        'pta',
        'eta',
        'tdn',
        'ata',
        'update_ata',
        'rtr',
        'fr',
        'frb',
        'capacity_f',
        'capacity_c',
        'capacity_w',
        'capacity_s',
        'capacity_m',
        'capacity_y',
        'pax_a_booked',
        'pax_c_booked',
        'pax_w_booked',
        'pax_y_booked',
        'pax_inf_booked',
        'pax_a_actual',
        'pax_c_actual',
        'pax_w_actual',
        'pax_y_actual',
        'pax_jmp_actual',
        'pax_inf_actual',
        'pax_adults_actual',
        'pax_m_actual',
        'pax_f_actual',
        'pax_ch_actual',
        'pax_mvt_total',
        'pax_mvt_inf',
        'baggage',
        'baggage_pcs',
        'cargo',
        'cargo_pcs',
        'eic',
        'mail',
        'mail_pcs',
        'fuel',
        'crew',
        'deadhead_crew',
        'cargo_in_cabin',
        'cmp_total_wt',
        'cmp_1_wt',
        'cmp_2_wt',
        'cmp_3_wt',
        'cmp_4_wt',
        'cmp_5_wt',
        'taxi',
        'trip',
        'eet',
        'remark',
        'gate',
        'gate_dep',
        'hex',
        'pos',
        'ckin_desk_no',
        'ckin_secured',
        'ckin_desk_used',
        'secured_gate',
        'ckin_opened',
        'ckin_closed',
        'bdg_gate_opened',
        'bdg_gate_started',
        'bdg_gate_completed',
        'bdg_gate_closed',
        'ckin_staff',
        'gate_staff',
        'spvr',
        'spvr_remarks',
        'flight_other',
        'flight_ramp',
        'flight_docs_check',
        'flight_schedule_info',
        'flight_booking_status',
        'flight_special',
        'create_type',
        'created_by_id',
        'updated_by_id',
        'call_sign',
        'ptd',
        'ctot',
        'tobt',
        'eibt',
        'tsat',
        'eic_pcs',
        'transit_pcs',
        'created_at',
        'scrapper_failed',
        'sdt_three_hours',
        'sdt_one_hour',
        'sdt_15_min',
        'fr_status',
        'fr_sat_status',
        'note_1',
        'note_2',
        'status',
        'cancellation_reason',
        'cancellation_received_at',
        'sod_completed',
        'removal_reason',
        'stand',
        'baggage_belt',
        'original_arrival_id',
        'actual_runway_off',
        'actual_runway_on',
        'terminal_origin',
        'terminal_destination',
        'codeshares',
        'codeshares_iata',
        'route',
        'is_processed',
        'etd_sta',
        'comment',
        'c_next_week',
        'atd_email_send',
        'creation_source',
    ];

    protected static function boot()
    {
        parent::boot();

        static::created(function ($flight) {
            app(\App\Services\FlightCreateUpdateService::class)->updateFlight($flight);
        });

        static::updated(function ($flight) {
            app(\App\Services\FlightCreateUpdateService::class)->updateFlight($flight);
        });
    }

    public function Pts()
    {
        return $this->hasOne(Pts::class, 'flight_id', 'id');
    }
    public function hrm_emp()
    {
        return $this->hasOne(Employee::class, 'id', 'updated_by_id');
    }

    public function flight_comm_ckin()
    {
        return $this->hasOne(flight_comm::class, 'flight_id');
    }
    public function flightSequence()
    {
        return $this->hasOne(FlightSequences::class, 'flight_id', 'id');
    }

    public function departureAirport()
    {
        return $this->belongsTo(Airport::class, 'departure_airport_id');
    }

    public function chats()
    {
        return $this->hasMany(Chat::class, 'flight_id');
    }

    public function arrivalAirport()
    {
        return $this->belongsTo(Airport::class, 'arrival_airport_id');
    }

    public function aircraft()
    {
        return $this->belongsTo(Aircraft::class, 'aircraft_id');
    }

    public function aircraftType()
    {
        return $this->belongsTo(AircraftType::class, 'aircraft_type_id');
    }

    public function flightNumber()
    {
        return $this->belongsTo(FlightNumber::class, 'master_id');
    }

    public function messages()
    {
        return $this->hasMany(Messages::class, 'flight_id');
    }

    public function messageData()
    {
        return $this->hasMany(Messages::class, 'flight_id')->orderBy('received_datetime', 'DESC');
    }

    public function ssr()
    {
        return $this->hasOne(SSR::class, 'flight_id');
    }

    public function flightdelays()
    {
        return $this->hasMany(FlightDelays::class);
    }

    public function delay()
    {
        return $this->hasOne(Delay::class, 'flight_id');
    }

    public function arr()
    {
        return $this->hasOne(Arr::class, 'flight_id', 'id');
    }

    public function trcs()
    {
        return $this->hasOne(TRC::class, 'flight_id', 'id');
    }

    public function trcsData()
    {
        return $this->hasOne(TRC::class, 'flight_id', 'id')->orderBy('created_at', 'desc');
    }

    public function arrData()
    {
        return $this->hasOne(Arr::class, 'flight_id', 'id')->orderBy('created_at', 'desc');
    }

    public function ckin()
    {
        return $this->hasOne(Ckin::class, 'flight_id', 'id')->orderBy('created_at', 'desc');
    }

    public function ptsData()
    {
        return $this->hasOne(Pts::class, 'flight_id', 'id')->orderBy('created_at', 'desc');
    }

    public function airline(): BelongsTo
    {
        return $this->belongsTo(Airline::class, 'airline_id');
    }

    public function sector_ldm()
    {
        return $this->hasMany(FlightSectorLdm::class, 'flight_id');
    }

    /**
     * Get CPM messages for this flight
     */
    public function cpmMessages()
    {
        return $this->hasMany(CpmParsedMessage::class, 'flight_id');
    }

    /**
     * Get LDM messages for this flight (alias for sector_ldm)
     */
    public function ldmMessages()
    {
        return $this->hasMany(FlightSectorLdm::class, 'flight_id');
    }

    public function chat_ssr()
    {
        return $this->hasOne(ChatSsr::class, 'flight_id');
    }

    public function catering()
    {
        return $this->hasOne(Catering::class, 'flight_id');
    }

    public function zone_seating()
    {
        return $this->hasOne(ZoneSeating::class, 'flight_id');
    }

    public function updatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by_id');
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by_id');
    }
    public function rosters()
    {
        return $this->hasMany(Roster::class, 'airport_id', 'id');
    }
    public function rosterServices()
    {
        return $this->hasMany(RosterService::class, 'flight_id', 'id');
    }

    public function delayCodes()
    {
        return $this->hasMany(FlightDelays::class, 'flight_delay_id', 'id');
    }


}
