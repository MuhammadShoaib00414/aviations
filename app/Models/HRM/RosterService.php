<?php

namespace App\Models\HRM;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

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
}
