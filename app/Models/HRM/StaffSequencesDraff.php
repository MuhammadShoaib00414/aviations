<?php

namespace App\Models\HRM;

use App\Models\Admin\Sla;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Admin\Flight;
use App\Models\Admin\AirlineSlaService;

class StaffSequencesDraff  extends Model
{ 
    use HasFactory;
    protected $table = 'staff_sequences_draff';
    protected $fillable = [
        'id',
        'sla_time_in',
        'sla_time_out',
        'dep_service',
        'arr_service',
        'turn_around_service',
        'sla_id',
        'airline_id',
        'airport_id',
        'created_at',
        'updated_at'
    ];

    public function slaService()
    {
        return $this->belongsTo(AirlineSlaService::class, 'sla_id');
    }

    public function airlineSla()
    {
        return $this->belongsTo(Sla::class, 'sla_id');
    }

    public function flight()
    {
        return $this->belongsTo(Flight::class, 'flight_id');
    }
}
