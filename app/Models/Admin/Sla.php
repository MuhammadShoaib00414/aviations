<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sla extends Model
{
    use HasFactory;

    protected $table = "airline_sla";

    protected $fillable = [
        'id',
        'airport_id',
        'airline_id',
        'service_id',
        'is_deleted',
    ];

    public function services()
    {
        return $this->belongsTo(Service::class, 'service_id');
    }

    public function airline()
    {
        return $this->belongsTo(Airline::class, 'airline_id');
    }

    public function airlineSlaServices()
    {
        return $this->hasMany(AirlineSlaService::class, 'airline_sla_id');
    }

    public function airport()
    {
        return $this->belongsTo(Airport::class, 'airport_id')->select(['id', 'iata_code']);
    }
}
