<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SSR extends Model
{
    use HasFactory;

    protected $table = 'flight_comm_ssr';

    protected $fillable = [
        'flight_id',
        'ssr_name',
         'umnr',
         'vip',
         'maas',
    ];
}
