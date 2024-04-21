<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SSR extends Model
{
    use HasFactory;

    protected $fillable = [
        'flight_id',
        'ssr',
        'pax_c',
        'pax_y',
        'pax_total',
    ];

    public function flight()
    {
        return $this->belongsTo(Flight::class, 'flight_id');
    }
}
