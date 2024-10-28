<?php

namespace App\Models\HRM;


use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Admin\Flight;
use App\Models\Admin\AirlineSlaService;
class RosterService extends Model
{
    use HasFactory;
    protected $table = 'roster_services';

    protected $fillable = [
        'roster_id',
        'flight_id',
        'service_id',
        'created_at',
        'updated_at'
    ];
    public function roaster()
    {
        return $this->belongsTo(Roster::class);
    }

    public function clients()
    {
        return $this->hasMany(RosterServiceClient::class);
    }

    public function roster()
    {
        return $this->belongsTo(Roster::class, 'roster_id', 'id');
    }

    /**
     * Get the flight associated with the roster service.
     */
    public function flight()
    {
        return $this->belongsTo(Flight::class);
    }

    /**
     * Get the service associated with the roster service.
     */
    public function service()
    {
        return $this->belongsTo(Service::class, 'service_id', 'id');
    }

    /**
     * Get the roster service employees associated with the roster service.
     */
    public function rosterServiceEmployees()
    {
        return $this->hasMany(RosterServiceClient::class, 'roster_service_id', 'id');
    }
    public function rosterServiceClients()
    {
        return $this->hasMany(RosterServiceClient::class);
    }

    //
    public function slaService()
    {
        return $this->belongsTo(AirlineSlaService::class, 'service_id', 'id');
    }

    public function rosterEmployees()
    {
        return $this->hasOne(RosterServiceClient::class, 'roster_service_id', 'id');
    }
}
