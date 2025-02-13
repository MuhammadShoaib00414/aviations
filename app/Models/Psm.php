<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use app\Models\PsmDetail;

class Psm extends Model
{
    use HasFactory;

    protected $table = 'psm';
    protected $fillable = [
        'flight_number',
         'date',
         'origin',
         'segment',
         'destination',
         'passengers',
         'ssr',
         'wchr_y',
         'wchr_c',
         'wchs_y',
         'wchs_c',
         'wchc_y',
         'wchc_c',
         'wcmp_y',
         'wcmp_c',
         'blnd_y',
         'blnd_c',
         'petc_y',
         'speq_y',
         'lang_y',
         'lang_c',
         'tier_y',
         'tier_c',
         'flight_id',
         'wchs_m',
         'wchr_m'
     ];
 
     public function psm()
     {
         return $this->belongsTo(Psm::class);
     }

    public function details()
    {
        return $this->hasMany(PsmDetail::class);
    }
}
