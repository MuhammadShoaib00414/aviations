<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TRC extends Model
{
    use HasFactory;
    

    protected $table="t_r_c_s";


    protected $fillable = [
        'name',
        'mobile',
        'remarks',
        'crew',
        'pantry',
        'uplifted',
        'captain',
        'dow',
        'doi_trc',
        'mtow',
        'rtow',
        'taxi',
        'block',
        'altn',
        'take_off',
        'trip',
        'eet',
        'dest',
        'pos_2',
        'lr',
        'content',
        'uld_id',
        'owner',
        'pcs',
        'wt',
        'vr',
        'noctoc',
        'details',
        'flight_id',
        'pos_trc',
        'gate_trc',
        'tof_fuel',
        'stand',
        'baggage_belt',
    ];


}
