<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Dsr extends Model
{
    use HasFactory;
    protected $table="dsr";
    protected $fillable = [
        'doi',
        'date',
        'pax_name',
        'currency',
        'amount',
        'pnr',
        'fop',
        'service_type',
        'flt_no',
        'flight_id',
    ];
}
