<?php

namespace App\Models\HRM;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RoasterService extends Model
{
    use HasFactory;
    protected $table = 'roaster_services';

    protected $fillable = [
        'roaster_id',
        'flight_id',
        'service_id',
        'created_at',
        'updated_at'
    ];
    public function roaster()
    {
        return $this->belongsTo(Roaster::class);
    }

    public function clients()
    {
        return $this->hasMany(RoasterServiceClient::class);
    }
}
