<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Admin\Airport;
class FlightSectorLdm extends Model
{
    use HasFactory;

    protected $table='flight_sector_ldm';

    protected $fillable = [
        'flight_id'             ,
        'arrival_id'            ,
        'pax_a_booked'          ,
        'pax_c_booked'          ,
        'pax_w_booked'          ,
        'pax_y_booked'          ,
        'pax_inf_booked'        ,
        'pax_a_actual'          ,
        'pax_c_actual'          ,
        'pax_w_actual'          ,
        'pax_y_actual'          ,
        'pax_jmp_actual'        ,
        'pax_m_actual'          ,
        'pax_f_actual'          ,
        'pax_ch_actual'         ,
        'pax_adults_actual'     ,
        'pax_inf_actual'        ,
        'pax_mvt_total'         ,
        'pax_mvt_inf'           ,
        'baggage'               ,
        'baggage_pcs'           ,
        'cargo'                 ,
        'cargo_pcs'             ,
        'eic'                   ,
        'mail'                  ,
        'mail_pcs'              ,
        'cmp_total_wt'          ,
        'cmp_1_wt'              ,
        'cmp_2_wt'              ,
        'cmp_3_wt'              ,
        'cmp_4_wt'              ,
        'cmp_5_wt'              ,
        'deadhead_crew'         ,
        'cargo_in_cabin'        ,
        'total_dead_weight'     ,
        'jump_seat_passenger'   ,
        'transit'               ,
        'eic_pcs'               ,
        'transit_pcs'
    ];

    public function arrivalAirport()
    {
        return $this->belongsTo(Airport::class, 'arrival_id');
    }

}
