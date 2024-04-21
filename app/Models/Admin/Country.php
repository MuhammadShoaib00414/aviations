<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Country extends Model
{
    use HasFactory;
    public $table = "countries";

    protected $fillable = [
        'id',
        'name',
        'iso_code',
        'dafif_code',
        'created_ip',
        'updated_ip',
        'created_by',
        'updated_by',
        'created_at',
        'updated_at,'
    ];

    public function airlines()
    {
        return $this->hasOne(Airline::class, 'country_id');
    }

    public function airports()
    {
        return $this->hasOne(Airport::class, 'country_id');
    }
}
